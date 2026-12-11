<?php

namespace App\Http\Controllers;

use App\Models\Personnalisation;
use App\Models\QrCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Création et gestion des QR codes de l'utilisateur connecté.
 * Un utilisateur ne voit et ne modifie que ses QR codes ; l'ADMIN voit tout.
 */
class QrCodeController extends Controller
{
    /** « Mes codes » : liste paginée. */
    public function index(): View
    {
        $user = Auth::user();

        $codes = QrCode::query()
            ->when($user->role !== 'ADMIN', fn ($q) => $q->where('id_user', $user->id_user))
            ->orderByDesc('id')
            ->paginate(10);

        return view('codes.index', ['codes' => $codes]);
    }

    /** Formulaire de création. */
    public function create(): View
    {
        return view('codes.create');
    }

    /** Enregistre un nouveau QR code. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:URL,TEXTE,EMAIL,WIFI,VCARD'],

            'url' => ['required_if:type,URL', 'nullable', 'url', 'max:2000'],
            'texte' => ['required_if:type,TEXTE', 'nullable', 'string', 'max:1000'],
            'email' => ['required_if:type,EMAIL', 'nullable', 'email', 'max:150'],

            'wifi_ssid' => ['required_if:type,WIFI', 'nullable', 'string', 'max:64'],
            'wifi_password' => ['nullable', 'string', 'max:64'],
            'wifi_securite' => ['nullable', 'in:WPA,WEP,nopass'],

            'vcard_nom' => ['required_if:type,VCARD', 'nullable', 'string', 'max:100'],
            'vcard_tel' => ['nullable', 'string', 'max:30'],
            'vcard_email' => ['nullable', 'email', 'max:150'],

            'nb_scans_max' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'date_expiration' => ['nullable', 'date', 'after:now'],

            'couleur_fond' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'couleur_points' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/', 'different:couleur_fond'],
        ], [
            'couleur_points.different' => 'Les couleurs du fond et des points doivent être différentes, sinon le QR code est illisible.',
        ]);

        $qr = DB::transaction(function () use ($data) {
            $perso = Personnalisation::create([
                'forme' => 'carre',
                'couleur_fond' => strtoupper($data['couleur_fond']),
                'couleur_points' => strtoupper($data['couleur_points']),
            ]);

            return QrCode::create([
                'titre' => $data['titre'],
                'contenu' => $this->construireContenu($data),
                'type' => $data['type'],
                'code_court' => $this->nouveauCodeCourt(),
                'nb_scans_max' => (int) ($data['nb_scans_max'] ?? 0),
                'nb_scans_actuel' => 0,
                'statut' => 'ACTIF',
                'date_creation' => now(),
                'date_expiration' => $data['date_expiration'] ?? null,
                'id_user' => Auth::id(),
                'id_perso' => $perso->id_perso,
            ]);
        });

        return redirect()->route('codes.index')
            ->with('status', "QR code « {$qr->titre} » créé.");
    }

    /**
     * Modifie le quota de scans (0 = illimité).
     * Un quota > 0 doit dépasser le nombre de scans déjà effectués.
     * Un QR expiré par quota repasse à ACTIF ; un QR en pause reste en pause.
     * Appelée depuis « Mes codes » (codes.quota) et depuis le tableau de bord (dashboard.quota).
     */
    public function updateQuota(Request $request, QrCode $qr): RedirectResponse
    {
        $this->autoriser($qr);

        $data = $request->validate([
            'nb_scans_max' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], [
            'nb_scans_max.required' => 'Veuillez saisir un quota maximum.',
            'nb_scans_max.integer' => 'Le quota doit être un nombre entier.',
            'nb_scans_max.min' => 'Le quota ne peut pas être négatif (0 = illimité).',
        ]);

        $nouveauQuota = (int) $data['nb_scans_max'];

        if ($nouveauQuota > 0 && $nouveauQuota <= (int) $qr->nb_scans_actuel) {
            return back()
                ->withErrors([
                    'nb_scans_max' => "Le nouveau quota ({$nouveauQuota}) doit être supérieur aux scans déjà effectués ({$qr->nb_scans_actuel}), ou égal à 0 pour illimité.",
                ])
                ->withInput();
        }

        $qr->nb_scans_max = $nouveauQuota;

        if ($qr->statut !== 'INACTIF') {
            $qr->statut = $this->statutCalcule($qr);
        }

        $qr->save();

        $message = $qr->statut === 'EXPIRE'
            ? 'Quota mis à jour, mais la date d\'expiration est dépassée.'
            : "Quota du QR code « {$qr->code_court} » mis à jour.";

        // « success » est affiché par le tableau de bord, « status » par le layout « Mes codes ».
        return back()->with(['success' => $message, 'status' => $message]);
    }

    /** Met un QR en pause (INACTIF) ou le réactive. */
    public function togglePause(QrCode $qr): RedirectResponse
    {
        $this->autoriser($qr);

        if ($qr->statut === 'ACTIF') {
            $qr->statut = 'INACTIF';
        } elseif ($qr->statut === 'INACTIF') {
            $qr->statut = $this->statutCalcule($qr);
        } else {
            return back()->withErrors([
                'qr' => 'Ce QR code est expiré : augmentez son quota ou sa date d\'expiration pour le réactiver.',
            ]);
        }

        $qr->save();

        return back()->with('status', 'Statut mis à jour.');
    }

    /** Supprime un QR code (et ses scans, par cascade) ainsi que sa personnalisation. */
    public function destroy(QrCode $qr): RedirectResponse
    {
        $this->autoriser($qr);

        DB::transaction(function () use ($qr) {
            $idPerso = $qr->id_perso;
            $qr->delete();
            Personnalisation::where('id_perso', $idPerso)->delete();
        });

        return redirect()->route('codes.index')->with('status', 'QR code supprimé.');
    }

    // ------------------------------------------------------------------

    private function autoriser(QrCode $qr): void
    {
        $user = Auth::user();

        abort_unless($user->role === 'ADMIN' || (int) $qr->id_user === (int) $user->id_user, 403);
    }

    /** ACTIF sauf si le quota est atteint ou la date d'expiration dépassée. */
    private function statutCalcule(QrCode $qr): string
    {
        return ($qr->hasReachedQuota() || $qr->isExpiredByDate()) ? 'EXPIRE' : 'ACTIF';
    }

    private function nouveauCodeCourt(): string
    {
        do {
            $code = Str::lower(Str::random(8));
        } while (QrCode::where('code_court', $code)->exists());

        return $code;
    }

    /** Construit le texte stocké dans qr_codes.contenu selon le type. */
    private function construireContenu(array $d): string
    {
        return match ($d['type']) {
            'URL' => $d['url'],
            'TEXTE' => $d['texte'],
            'EMAIL' => $d['email'],
            'WIFI' => sprintf(
                'WIFI:T:%s;S:%s;P:%s;;',
                $d['wifi_securite'] ?? 'WPA',
                $this->echapperWifi($d['wifi_ssid']),
                $this->echapperWifi($d['wifi_password'] ?? ''),
            ),
            'VCARD' => implode("\n", array_filter([
                'BEGIN:VCARD',
                'VERSION:3.0',
                'FN:'.$d['vcard_nom'],
                ! empty($d['vcard_tel']) ? 'TEL:'.$d['vcard_tel'] : null,
                ! empty($d['vcard_email']) ? 'EMAIL:'.$d['vcard_email'] : null,
                'END:VCARD',
            ])),
        };
    }

    /** Dans un QR Wi-Fi, les caractères \ ; , : " doivent être précédés d'un antislash. */
    private function echapperWifi(string $valeur): string
    {
        return addcslashes($valeur, '\;,:"');
    }
}

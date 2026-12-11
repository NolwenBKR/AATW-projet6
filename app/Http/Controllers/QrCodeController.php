<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public function updateQuota(Request $request, QrCode $qrCode): RedirectResponse
    {
        $user = $request->user();

        if (
            $qrCode->id_user !== null
            && (int) $qrCode->id_user !== (int) ($user->id_user ?? $user->id)
            && strtoupper((string) ($user->role ?? '')) !== 'ADMIN'
        ) {
            abort(403, 'Accès non autorisé à ce QR code.');
        }

        $validated = $request->validate([
            'nb_scans_max' => ['required', 'integer', 'min:0'],
        ], [
            'nb_scans_max.required' => 'Veuillez saisir un quota maximum.',
            'nb_scans_max.integer'  => 'Le quota doit être un nombre entier.',
            'nb_scans_max.min'      => 'Le quota ne peut pas être négatif (0 = illimité).',
        ]);

        $nouveauQuota = (int) $validated['nb_scans_max'];

        if ($nouveauQuota > 0 && $nouveauQuota <= (int) $qrCode->nb_scans_actuel) {
            return back()
                ->withErrors([
                    'nb_scans_max' => "Le nouveau quota ({$nouveauQuota}) doit être supérieur aux scans déjà effectués ({$qrCode->nb_scans_actuel}), ou égal à 0 pour illimité.",
                ])
                ->withInput();
        }

        $qrCode->nb_scans_max = $nouveauQuota;

        if (! $qrCode->isExpiredByDate()) {
            $qrCode->statut = 'ACTIF';
        }

        $qrCode->save();

        $message = $qrCode->statut === 'ACTIF'
            ? "Quota du QR code « {$qrCode->code_court} » mis à jour et statut remis à ACTIF."
            : "Quota mis à jour, mais la date d'expiration est dépassée.";

        return back()->with('success', $message);
    }
}
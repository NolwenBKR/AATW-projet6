<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\Scan;
use App\Services\GeoIp;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ScanController extends Controller
{
    public function redirect(Request $request, string $code_court, GeoIp $geoIp): RedirectResponse|Response
    {
        // Géolocalisation AVANT la transaction : l'appel HTTP ne doit pas
        // garder le verrou de la ligne qr_codes pendant qu'il attend l'API.
        $geo = $geoIp->lookup($request->ip());

        $result = DB::transaction(function () use ($request, $code_court, $geo) {
            /** @var QrCode $qr */
            $qr = QrCode::where('code_court', $code_court)
                ->lockForUpdate()
                ->firstOrFail();

            if ($qr->isExpiredByDate() && $qr->statut === 'ACTIF') {
                $qr->update(['statut' => 'EXPIRE']);
                $qr->refresh();
            }

            if (! $qr->canBeScanned()) {
                $this->recordScan($request, $qr, true, $geo);

                $reason = match (true) {
                    $qr->hasReachedQuota() || $qr->statut === 'EXPIRE' => 'quota_or_expired',
                    $qr->statut === 'INACTIF' => 'inactive',
                    default => 'unavailable',
                };

                return ['allowed' => false, 'qr' => $qr, 'reason' => $reason];
            }

            // Déclenche le trigger MySQL trg_scan_apres_insert qui incrémente nb_scans_actuel
            // et passe statut à 'EXPIRE' si nb_scans_max > 0 est atteint.
            $this->recordScan($request, $qr, false, $geo);

            return ['allowed' => true, 'qr' => $qr->fresh()];
        });

        if (! $result['allowed']) {
            return response()->view('qr.blocked', [
                'qr' => $result['qr'],
                'reason' => $result['reason'],
            ], 410);
        }

        /** @var QrCode $qr */
        $qr = $result['qr'];

        if ($qr->type === 'URL' && filter_var($qr->contenu, FILTER_VALIDATE_URL)) {
            return redirect()->away($qr->contenu);
        }

        return response()->view('qr.content', ['qr' => $qr]);
    }

    /**
     * @param array{country: ?string, city: ?string} $geo
     */
    private function recordScan(Request $request, QrCode $qr, bool $blocked, array $geo): Scan
    {
        return Scan::create([
            'qr_id' => $qr->id,
            'ip_address' => $request->ip() ?? '0.0.0.0',
            'country' => $geo['country'] ?? $request->header('CF-IPCountry'),
            'city' => $geo['city'],
            'bloque' => $blocked,
        ]);
    }
}
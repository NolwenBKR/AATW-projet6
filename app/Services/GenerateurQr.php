<?php

namespace App\Services;

use App\Models\QrCode;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PdfWriter;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\Result\ResultInterface;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Facades\DB;

class GenerateurQr
{
    public function generer(QrCode $qr, string $format = 'png'): ResultInterface
    {
        $writer = match ($format) {
            'png' => new PngWriter(),
            'svg' => new SvgWriter(),
            'pdf' => new PdfWriter(),
        };

        // Wi-Fi : contenu direct. Autres types : lien court, pour compter les scans.
        $donnees = $qr->type === 'WIFI'
            ? $qr->contenu
            : rtrim(config('app.url'), '/').'/q/'.$qr->code_court;

        // Couleurs choisies à la création (table personnalisation). Noir sur blanc par défaut.
        $perso = DB::table('personnalisation')->where('id_perso', $qr->id_perso)->first();

        return (new Builder(
            writer: $writer,
            data: $donnees,
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 400,
            margin: 20,
            foregroundColor: $this->couleur($perso->couleur_points ?? null, new Color(0, 0, 0)),
            backgroundColor: $this->couleur($perso->couleur_fond ?? null, new Color(255, 255, 255)),
        ))->build();
    }

    /** Convertit "#RRGGBB" en objet Color ; renvoie $defaut si la valeur est invalide. */
    private function couleur(?string $hex, Color $defaut): Color
    {
        if ($hex === null || ! preg_match('/^#([0-9A-Fa-f]{2})([0-9A-Fa-f]{2})([0-9A-Fa-f]{2})$/', $hex, $m)) {
            return $defaut;
        }

        return new Color(hexdec($m[1]), hexdec($m[2]), hexdec($m[3]));
    }
}

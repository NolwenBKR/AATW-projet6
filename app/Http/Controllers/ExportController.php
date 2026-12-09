<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function export(Request $request)
    {
        $f = $request->validate([
            'format'  => 'required|in:csv,pdf',
            'qr_id'   => 'nullable|integer',
            'from'    => 'nullable|date',
            'to'      => 'nullable|date|after_or_equal:from',
            'country' => 'nullable|string|max:60',
            'city'    => 'nullable|string|max:60',
            'ip'      => 'nullable|string|max:45',
        ]);

        $name = 'scans_' . now()->format('Y-m-d_His');

        if ($f['format'] === 'csv') {
            return $this->csv($f, $name);
        }

        return $this->pdf($f, $name);
    }

    private function csv(array $f, string $name)
    {
        return response()->streamDownload(function () use ($f) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 pour Excel
            fputcsv($out, ['Date', 'QR', 'IP', 'Pays', 'Ville'], ';');

            foreach (Scan::filter($f)->orderByDesc('scanned_at')->cursor() as $s) {
                fputcsv($out, [
                    $s->scanned_at->format('d/m/Y H:i'),
                    $s->qr_id,
                    $s->ip_address,
                    $s->country,
                    $s->city,
                ], ';');
            }
            fclose($out);
        }, "$name.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

   private function pdf(array $f, string $name)
{
    $query = Scan::filter($f);
    $total = (clone $query)->count();
    $scans = $query->orderByDesc('scanned_at')->limit(2000)->get();

    return Pdf::loadView('exports.scans-pdf', [
        'scans'   => $scans,
        'total'   => $total,
        'filters' => $f,
        'date'    => now(),
    ])->setPaper('a4')->download("$name.pdf");
}
}
<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatsController extends Controller
{
    private function filters(Request $request): array
    {
        $f = $request->validate([
            'qr_id'       => 'nullable|integer',
            'from'        => 'nullable|date',
            'to'          => 'nullable|date|after_or_equal:from',
            'country'     => 'nullable|string|max:80',
            'city'        => 'nullable|string|max:80',
            'granularity' => 'nullable|in:day,week,month',
            'level'       => 'nullable|in:country,city',
        ]);

        // Un utilisateur ne peut pas demander les stats d'un QR qui n'est pas à lui
        if (! empty($f['qr_id']) && ! Scan::ownsQr(Auth::user(), $f['qr_id'])) {
            abort(403);
        }

        return $f;
    }

    private function base(array $f)
    {
        return Scan::forUser(Auth::user())->filter($f);
    }

    public function byPeriod(Request $request)
    {
        $f = $this->filters($request);
        $f['from'] = $f['from'] ?? now()->subDays(29)->toDateString();
        $f['to']   = $f['to']   ?? now()->toDateString();
        $g = $f['granularity'] ?? 'day';

        $format = match ($g) {
            'month' => '%Y-%m',
            'week'  => '%x-S%v',
            default => '%Y-%m-%d',
        };

        $rows = $this->base($f)->valid()
            ->selectRaw("DATE_FORMAT(scanned_at, '$format') as period, COUNT(*) as total")
            ->groupBy('period')->orderBy('period')->get()
            ->pluck('total', 'period');

        if ($g === 'day') {
            $data = collect(CarbonPeriod::create($f['from'], $f['to']))->map(fn($d) => [
                'period' => $d->format('Y-m-d'),
                'total'  => (int) ($rows[$d->format('Y-m-d')] ?? 0),
            ])->values();
        } else {
            $data = $rows->map(fn($t, $p) => ['period' => $p, 'total' => (int) $t])->values();
        }

        return response()->json($data);
    }

    public function byZone(Request $request)
    {
        $f = $this->filters($request);
        $col = ($f['level'] ?? 'country') === 'city' ? 'city' : 'country';

        $data = $this->base($f)->valid()
            ->selectRaw("COALESCE($col, 'Inconnu') as zone, COUNT(*) as total")
            ->groupBy('zone')->orderByDesc('total')->limit(10)->get();

        return response()->json($data);
    }

    public function summary(Request $request)
    {
        $f = $this->filters($request);

        return response()->json([
            'valides' => $this->base($f)->where('bloque', false)->count(),
            'bloques' => $this->base($f)->where('bloque', true)->count(),
        ]);
    }
}
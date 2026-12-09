<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScanHistoryController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->validate([
            'qr_id'    => 'nullable|integer',
            'from'     => 'nullable|date',
            'to'       => 'nullable|date|after_or_equal:from',
            'country'  => 'nullable|string|max:60',
            'city'     => 'nullable|string|max:60',
            'ip'       => 'nullable|string|max:45',
            'per_page' => 'nullable|integer|min:5|max:100',
        ]);

        if (! empty($f['qr_id']) && ! Scan::ownsQr(Auth::user(), $f['qr_id'])) {
            abort(403);
        }

        return Scan::forUser(Auth::user())->filter($f)
            ->orderByDesc('scanned_at')
            ->paginate($f['per_page'] ?? 25)
            ->withQueryString();
    }
}
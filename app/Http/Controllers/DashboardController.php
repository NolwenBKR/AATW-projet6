<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $userId = $user->id_user ?? $user->id;

        $query = QrCode::query();

        if (strtoupper((string) ($user->role ?? '')) !== 'ADMIN') {
            $query->where('id_user', $userId);
        }

        $qrCodes = $query->orderByDesc('date_creation')->get();

        return view('dashboard', compact('qrCodes'));
    }
}
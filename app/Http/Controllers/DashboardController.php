<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return view('dashboard.admin', [
                'jumlahLowongan' => Lowongan::count(),
                'jumlahLamaran' => Lamaran::count(),
            ]);
        }

        return view('dashboard.pelamar', [
            'lamarans' => Lamaran::with('lowongan')
                ->where('user_id', $user->id)
                ->latest()
                ->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Compte;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalComptes = Compte::count();
        $comptesActifs = Compte::where('actif', true)->count();

        return view('dashboard', [
            'totalComptes' => $totalComptes,
            'comptesActifs' => $comptesActifs,
            'clientsActifs' => Client::where('actif', true)->count(),
            'agencesOuvertes' => Agence::whereNull('date_cloture')->count(),
            'soldeTotal' => Compte::where('actif', true)->sum('solde'),
            'tauxComptesActifs' => $totalComptes > 0 ? (int) round($comptesActifs / $totalComptes * 100) : 0,
            'comptesRecents' => Compte::with(['agence', 'clients'])
                ->latest('date_creation')
                ->limit(8)
                ->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Employee;
use App\Models\Attendance; // Importation du modèle Attendance
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Leave;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [];
        
        // 1. Récupérer le pointage du jour pour l'utilisateur connecté
        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', Carbon::today()->toDateString())
            ->first();
        
        // 2. Récupérer les 5 dernières demandes de congés de l'utilisateur
        $myLeaves = Leave::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // 3. Logique Différenciée selon le rôle [cite: 5]
        if ($user->role === 'admin' || $user->role === 'rh') {
            $stats = [
                'totalEmployees' => Employee::count(), // [cite: 9]
                'newRequests' => 0, // À lier plus tard à la table 'leaves' [cite: 30]
                'activeContracts' => 0, // À lier plus tard à la table 'contracts' [cite: 29]
            ];
        } 
        else {
            $employee = $user->employee;
            $stats = [
                'matricule' => $employee->matricule ?? 'Non défini',
                'poste' => $employee->poste ?? 'Non assigné',
                'remainingLeaves' => $employee->leave_balance ?? 0, // <--- ICI : Valeur dynamique
            ];
        }

        // 4. UN SEUL RETURN avec toutes les données
        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'attendance' => $attendance,
            'myLeaves' => $myLeaves
        ]);
    }
}
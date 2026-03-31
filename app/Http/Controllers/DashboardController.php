<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [];

        // Logique Différenciée selon le rôle
        if ($user->role === 'admin' || $user->role === 'rh') {
            $stats = [
                'totalEmployees' => Employee::count(),
                'newRequests' => 0, // À lier plus tard à une table 'Congés'
                'activeContracts' => 0,
            ];
        } else {
            // L'employé ne voit que ses propres infos
            $employee = $user->employee;
            $stats = [
                'matricule' => $employee->matricule ?? 'Non défini',
                'poste' => $employee->poste ?? 'Non assigné',
                'remainingLeaves' => 15, // Exemple statique
            ];
        }

        return Inertia::render('Dashboard', [
            'stats' => $stats
        ]);
    }
}

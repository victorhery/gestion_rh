<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Leave;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = \App\Models\Leave::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return inertia('Admin/LeaveList', [
            'leaves' => $leaves
        ]);
    }

    public function updateStatus(Request $request, \App\Models\Leave $leave)
    {
        $request->validate(['status' => 'required|in:approuvé,rejeté']);

        // Si on approuve et que ce n'était pas déjà approuvé
        if ($request->status === 'approuvé' && $leave->status !== 'approuvé') {
            $start = Carbon::parse($leave->start_date);
            $end = Carbon::parse($leave->end_date);
            
            // Calcul du nombre de jours (incluant le jour de début)
            $daysCount = $start->diffInDays($end) + 1;

            $employee = $leave->user->employee;
            
            if ($employee) {
                $employee->leave_balance -= $daysCount;
                $employee->save();
            }
        }

        $leave->update(['status' => $request->status]);

        return redirect()->back();
    }
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        // Utiliser Auth::id() est plus court et évite souvent l'erreur Intelephense
        Leave::create([
            'user_id'    => Auth::id(), 
            'type'       => $request->type,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'reason'     => $request->reason,
            'status'     => 'en_attente',
        ]);

        // 3. Retour au Dashboard avec un message de succès
        return redirect()->back()->with('message', 'Votre demande de congé a été envoyée !');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Inertia\Inertia;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')
            ->where('date', now()->toDateString())
            ->orderBy('check_in', 'desc')
            ->get();

        return Inertia::render('Admin/AttendanceList', [
            'attendances' => $attendances
        ]);
    }
    // Enregistrer l'arrivée (Check-in)
    public function checkIn(Request $request)
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();

        // Vérifier si l'utilisateur a déjà pointé aujourd'hui
        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->first();

        if (!$attendance) {
            Attendance::create([
                'user_id' => $userId,
                'date' => $today,
                'check_in' => Carbon::now()->toTimeString(),
                'status' => Carbon::now()->format('H:i') > '08:30' ? 'retard' : 'présent',
            ]);
        }

        return redirect()->back();
    }

    // Enregistrer le départ (Check-out)
    public function checkOut(Request $request)
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $userId)
                                ->where('date', $today)
                                ->first();

        if ($attendance && !$attendance->check_out) {
            $attendance->update([
                'check_out' => Carbon::now()->toTimeString(),
            ]);
        }

        return redirect()->back();
    }
}

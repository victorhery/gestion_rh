<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Employee;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class EmployeeManagementController extends Controller
{
    public function index()
    {
        // On récupère tous les employés avec les infos de l'utilisateur lié
       // $employees = Employee::with('user')->get();

        return Inertia::render('Admin/EmployeeList', [
            'employees' => Employee::with('user')->get()
        ]);
    }

   public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Au lieu de auth()->user(), on utilise la Facade Auth :
        $auth = Auth::user();

        // On vérifie si l'utilisateur est admin
        if ($auth && $auth->role !== 'admin') {
            abort(403, 'Action non autorisée');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,rh,employe'
        ]);

        $user->update($validated);

        return back();
    }
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        
        // Auth::id() est mieux compris par VS Code que auth()->id()
        if ($employee->user_id === Auth::id()) {
            abort(403, 'Auto-suppression interdite');
        }

        $employee->delete();

        return back();
    }

    
}

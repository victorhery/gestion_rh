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
    public function edit(Employee $employee)
{
    return Inertia::render('Admin/EmployeeEdit', [
        'employee' => $employee->load('user'), // On charge aussi les infos de l'utilisateur
    ]);
}

   // Pour enregistrer les modifications
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'department' => 'nullable|string',
            'post' => 'nullable|string',
        ]);

        // Mise à jour de l'utilisateur (Identity)
        $employee->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Mise à jour de l'employé (Métier)
        $employee->update([
            'department' => $request->department,
            'post' => $request->post,
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Employé mis à jour.');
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

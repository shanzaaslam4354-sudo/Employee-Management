<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();

        $totalSalary = Employee::sum('salary');

        $departments = Employee::distinct('department')->count('department');

        $recentEmployees = Employee::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalEmployees',
            'totalSalary',
            'departments',
            'recentEmployees'
        ));
    }
}
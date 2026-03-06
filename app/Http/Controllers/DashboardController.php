<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Companies;
use App\Models\Employee;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Companies with counts of active and inactive employees
        $companies = Companies::withCount([
            'employees as active_count' => function ($query) {
                $query->where('status', 'active');
            },
            'employees as inactive_count' => function ($query) {
                $query->where('status', 'inactive');
            }
        ])->get();

        // Employees query
        $query = Employee::with('company');

        // Search by employee name
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('first_name', 'like', '%'.$request->search.'%')
                  ->orWhere('last_name', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by company
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->paginate(10);
        $allCompanies = Companies::all();

        return view('dashboard', compact('companies', 'employees', 'allCompanies'));
    }
}

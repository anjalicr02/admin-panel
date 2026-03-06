<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Requests\EmployeeRequest;
use App\Models\Companies;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('company')->where('status','active');
    
        // Filter by company
        if($request->company_id){
            $query->where('company_id', $request->company_id);
        }
    
        $employees = $query->paginate(10);
        $companies = Companies::all();
    
        return view('employees.employee_list', compact('employees','companies'));
    }

    public function create()
    {
        $companies = Companies::all();
        return view('employees.employee_create', compact('companies'));
    }

    
    public function edit(Employee $employee)
    {
        $companies = Companies::all();
        return view('employees.employee_edit', compact('employee', 'companies'));
    }

    public function store(EmployeeRequest $request)
    {
        Employee::create($request->validated());
    
        return redirect()->route('employees.index')
                ->with('success','Employee created successfully');
    }
    
    public function update(EmployeeRequest $request, Employee $employee)
    {
       
        $employee->update($request->validated());
    
        return redirect()->route('employees.index')
                ->with('success','Employee updated successfully');
    }
    
    public function destroy(Employee $employee)
    {
        $employee->update(['status' => 'inactive']);

        return redirect()->route('employees.index')
                ->with('success','Employee marked as inactive');
    }
}

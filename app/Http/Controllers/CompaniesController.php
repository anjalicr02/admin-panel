<?php

namespace App\Http\Controllers;

use App\Models\Companies;
use Illuminate\Http\Request;

class CompaniesController extends Controller
{
    public function index()
    {
        $companies = Companies::withCount([
            'employees as employees_count' => function ($query) {
                $query->where('status', 'active');
            }
        ])->paginate(10);

        return view('companies.company_list', compact('companies'));
    }

    public function create()
    {
        return view('companies.company_create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|unique:companies,name',
            'email' => 'required|email',
            'website' => 'nullable',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $logoName = null;

        if ($request->hasFile('logo')) {

            $logoName = time().'.'.$request->logo->extension();

            $request->logo->move(public_path('logos'), $logoName);
        }

        Companies::create([
            'name' => $request->name,
            'email' => $request->email,
            'website' => $request->website,
            'logo' => $logoName
        ]);

        return redirect()->route('companies.index')
        ->with('success','Company Created Successfully');
    }


    public function edit(Companies $company)
    {
        return view('companies.company_edit', compact('company'));
    }

    public function update(Request $request, Companies $company)
    {
        $request->validate([
            'name' => 'required|unique:companies,name,'.$company->id,
            'email' => 'nullable|email',
            'website' => 'nullable'
        ]);

        $company->update([
            'name' => $request->name,
            'email' => $request->email,
            'website' => $request->website
        ]);

        return redirect()->route('companies.index')
                ->with('success','Company updated successfully');
    }

    public function destroy(Companies $company)
    {
        if($company->employees()->count() > 0){
            return redirect()->back()
            ->with('error','Cannot delete company with employees');
        }

        $company->delete();

        return redirect()->route('companies.index')
        ->with('success','Company deleted successfully');
    }
}
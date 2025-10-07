<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
        
    
public function show()
    {
        $company = Company::first(); // fetch first company
        return view('admin.settings.company_show', compact('company'));
    }

    public function edit()
    {
        $company = Company::first();
        return view('admin.settings.company_edit', compact('company'));
    }

    public function update(Request $request)
    {
        $company = Company::first();

        $request->validate([
            'company_name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'address' => 'required|string',
            'gst_number' => 'nullable|string|max:50',
            'mobile_number' => 'nullable|string|max:15',
            'landline_number' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:10',
        ]);

        $company->update($request->all());

        return redirect()->route('company.show')->with('success', 'Company details updated successfully.');
    }
}



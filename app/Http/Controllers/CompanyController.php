<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
class CompanyController extends Controller
{
      public function index()
    {
        $companies = auth()->user()->companies;
        return response()->json($companies);
    }

    // Create new company
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'industry' => 'required|string',
        ]);

        $company = auth()->user()->companies()->create($validated);

        // Set first company as active if none selected yet
        if (!auth()->user()->active_company_id) {
            auth()->user()->update(['active_company_id' => $company->id]);
        }

        return response()->json(['message' => 'Company created', 'company' => $company], 201);
    }

    // Show single company
    public function show($id)
    {
        $company = Company::where('user_id', auth()->id())->findOrFail($id);
        return response()->json($company);
    }

    // Update company
    public function update(Request $request, $id)
    {
        $company = Company::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'industry' => 'required|string',
        ]);

        $company->update($validated);

        return response()->json(['message' => 'Company updated successfully', 'company' => $company]);
    }

    // Delete company
    public function destroy($id)
    {
        $company = Company::where('user_id', auth()->id())->findOrFail($id);
        $company->delete();

        return response()->json(['message' => 'Company deleted']);
    }
}


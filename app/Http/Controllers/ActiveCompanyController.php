<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class ActiveCompanyController extends Controller
{
   public function setActive($companyId)
    { $user = auth()->user();

 
    $company = Company::where('id', $companyId)
                      ->where('user_id', $user->id)
                      ->first();

    if (!$company) {
        return response()->json(['message' => 'Company not found or not owned by user'], 404);
    }

    // Set as active
    $user->update(['active_company_id' => $company->id]);

    return response()->json([
        'message' => 'Active company switched',
        'company' => $company
    ]);
}

}

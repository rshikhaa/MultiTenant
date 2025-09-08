<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ActiveCompanyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/profile', [AuthenticatedSessionController::class, 'profile']);
    Route::get('/companies', [CompanyController::class, 'index']);           // List
    Route::post('/companies', [CompanyController::class, 'store']);          // Create
    Route::get('/companies/{id}', [CompanyController::class, 'show']);       // View one
    Route::put('/companies/{id}', [CompanyController::class, 'update']);     // Update
    Route::delete('/companies/{id}', [CompanyController::class, 'destroy']); // Delete

    // Set Active Company
    Route::post('/companies/active/{id}', [ActiveCompanyController::class, 'setActive']);
});
Route::middleware(['auth:sanctum', 'active.company'])->group(function () {
    Route::get('/dashboard', function () {
        $activeCompanyId = request('active_company_id');

        return response()->json([
            'message' => 'You are accessing data for active company',
            'active_company_id' => $activeCompanyId,
        ]);
    });
});
require __DIR__.'/auth.php';

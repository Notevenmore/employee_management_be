<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyStructureController;

Route::middleware('auth:sanctum')->resource('company-structure', CompanyStructureController::class);
Route::middleware('auth:sanctum')->get('/structure', [CompanyStructureController::class, 'structure']);
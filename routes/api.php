<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QuestionApiController;
use App\Http\Controllers\QuestionBankFolderController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes للأسئلة
Route::prefix('questions')->group(function () {
    Route::get('/filter', [QuestionApiController::class, 'filter']);
    Route::get('/{id}', [QuestionApiController::class, 'show']);
});

// Routes للمراحل التعليمية والصفوف
Route::get('/stages/{stage}/classes', function ($stageId) {
    $classes = \App\Models\SchoolClass::where('educational_stage_id', $stageId)
        ->where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name']);
    
    return response()->json($classes);
});

// API لشجرة مجلدات بنك الأسئلة
Route::get('/question-bank/folders', [QuestionBankFolderController::class, 'apiTree']);
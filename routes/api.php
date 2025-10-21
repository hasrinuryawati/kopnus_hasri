<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Employer\JobController as EmployerJobController;
use App\Http\Controllers\Freelancer\ApplyController;
use App\Http\Controllers\PublicJobController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::prefix('auth')->group(function() {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:api')->group(function() {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

Route::get('/jobs', [PublicJobController::class, 'index']);
Route::get('/jobs/{job}', [PublicJobController::class, 'show']);

Route::middleware(['auth:api', 'role:employer'])->prefix('employer')->group(function() {
    Route::get('/jobs', [EmployerJobController::class, 'index']);
    Route::post('/jobs', [EmployerJobController::class, 'store']);
    Route::get('/jobs/{job}', [EmployerJobController::class, 'show']);
    Route::put('/jobs/{job}', [EmployerJobController::class, 'update']);
    Route::post('/jobs/{job}/publish', [EmployerJobController::class, 'publish']);
    Route::post('/jobs/{job}/unpublish', [EmployerJobController::class, 'unpublish']);
    Route::delete('/jobs/{job}', [EmployerJobController::class, 'destroy']);

    Route::get('/jobs/{job}/applications', [EmployerJobController::class, 'index']);
    Route::get('/jobs/{job}/applications/{applicationId}', [EmployerJobController::class, 'show']);
});

Route::middleware(['auth:api', 'role:freelancer'])->group(function() {
    Route::post('/jobs/{job}/apply', [ApplyController::class, 'store']);
});

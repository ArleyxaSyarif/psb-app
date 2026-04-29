<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Models\Student;
use App\Models\Provinsi;
use App\Models\Kabkot;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/provinsi', function () {
    return Provinsi::all();
});

Route::get('/kabkot', function () {
    return Kabkot::all();
});

Route::get('/kabkot/{provinsi_id}', function ($provinsi_id) {
    return Kabkot::where('provinsi_id', $provinsi_id)->get();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Rute pendaftaran siswa
    Route::post('/students', [StudentController::class, 'store']);

    Route::get('/students/check', function (\Illuminate\Http\Request $request) {
        $userId = $request->user()->id;

        $student = Student::where('user_id', $userId)->first();

        return response()->json([
            'has_registered' => $student ? true : false,
            'status' => $student ? $student->status : null
        ]);
    });


});
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Models\Student;
use App\Models\Provinsi;
use App\Models\Kabkot;
use Illuminate\Support\Facades\Route;
use App\Models\Hero;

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


Route::get('/hero', function () {
    $heroes = \App\Models\Hero::whereNotNull('hero')->latest()->get();

    return response()->json([
        'images' => $heroes->map(fn($h) => asset('storage/' . $h->hero)),
        'count' => $heroes->count()
    ]);
});

Route::get('/programs', function () {
    $programs = \App\Models\Program::all();
    return $programs->map(function($program) {
        return [
            'id' => $program->id,
            'title' => $program->title,
            'description' => $program->description,
            'image' => asset('storage/' . $program->image),
        ];
    });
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
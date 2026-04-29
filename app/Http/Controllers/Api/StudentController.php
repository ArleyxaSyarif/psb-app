<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function store(Request $request)
{

    $user = $request->user();

    $existing = Student::where('user_id', $user->id)->first();

    if ($existing) {
        return response()->json([
            'message' => 'Kamu sudah mendaftar, tunggu hasil pengumuman.'
        ], 403);
    }


    $validated = $request->validate([
        'nama_lengkap' => 'required',
        'email' => 'required|email|unique:students,email',
        'nomor_hp' => 'required',
        'alamat_ktp' => 'required',
        'alamat_domisili' => 'required',
        'kecamatan' => 'required',
        'kabupaten' => 'required',
        'provinsi' => 'required',
        'kewarganegaraan' => 'required',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required',
        'jenis_kelamin' => 'required',
        'status_pernikahan' => 'required',
        'agama' => 'required',
    ]);

    $student = Student::create([
        ...$validated,
        'user_id' => $user->id,
        'status' => 'pending'
    ]);


    return response()->json([
        'message' => 'Data berhasil disimpan',
        'student' => $student
    ]);
}
}

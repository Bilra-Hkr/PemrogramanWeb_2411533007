<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        // Mengarahkan ke view index di dalam folder student
        return view('student.index');
    }

    public function lingkaran()
    {
        $jari = 10;

        $luas = 3.14 * $jari * $jari;
        $keliling = 2 * 3.14 * $jari;

        return "
            <h2>Hasil Perhitungan Lingkaran</h2>
            <ul>
                <li><strong>Jari-jari:</strong> {$jari}</li>
                <li><strong>Luas:</strong> {$luas}</li>
                <li><strong>Keliling:</strong> {$keliling}</li>
            </ul>
        ";

    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            [
                'nim' => '120221001',
                'nama' => 'Andi',
                'prodi' => 'Teknologi Informasi',
                'sks' => 150,
                'ipk' => 3.80
            ],
            [
                'nim' => '120221002',
                'nama' => 'Budi',
                'prodi' => 'Sistem Informasi',
                'sks' => 90,
                'ipk' => 3.50
            ],
            [
                'nim' => '120221003',
                'nama' => 'Citra',
                'prodi' => 'Rekayasa Perangkat Lunak',
                'sks' => 70,
                'ipk' => 3.20
            ],
            [
                'nim' => '120221004',
                'nama' => 'Dewi',
                'prodi' => 'Teknik Elektro',
                'sks' => 140,
                'ipk' => 3.90
            ],
        ];

        return view('index', compact('mahasiswa'));
    }
}

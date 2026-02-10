<?php

namespace App\Controllers;

class Mahasiswa extends BaseController
{
    public function index()
    {
        // Data array mahasiswa
        $data = [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => [
                [
                    'nim' => '220101',
                    'nama' => 'Sintya Amelia',
                    'jurusan' => 'Teknik Informatika'
                ],
                [
                    'nim' => '220102',
                    'nama' => 'Budi Santoso',
                    'jurusan' => 'Sistem Informasi'
                ],
                [
                    'nim' => '220103',
                    'nama' => 'Jefri',
                    'jurusan' => 'Teknik Komputer'
                ]
            ]
        ];

        return view('mahasiswa/index', $data);
    }
}

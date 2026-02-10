<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Berita extends BaseController
{
   public function index()
    {
        // Data array di controller
        $data = [
            'title' => 'Daftar Berita',
            'berita' => [
                [
                    'id' => 1,
                    'judul' => 'Berita Pertama',
                    'penulis' => 'Admin',
                    'tanggal' => '2026-02-01'
                ],
                [
                    'id' => 2,
                    'judul' => 'Berita Kedua',
                    'penulis' => 'Editor',
                    'tanggal' => '2026-02-02'
                ],
                [
                    'id' => 3,
                    'judul' => 'Berita Ketiga',
                    'penulis' => 'Reporter',
                    'tanggal' => '2026-02-03'
                ]
            ]
        ];

        return view('berita/index', $data);
    }
}

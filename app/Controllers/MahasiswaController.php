<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MahasiswaController extends BaseController
{
       public function index()
    {
        // ambil data dari session
        $data['mahasiswa_views'] = session()->get('mahasiswa_views') ?? [];

        return view('mahasiswa_views/index', $data);
    }

    public function add()
    {
        return view('mahasiswa_views/add');
    }

    public function save()
    {
        $mahasiswa_views = session()->get('mahasiswa_views') ?? [];

        $mahasiswa_views[] = [
            'name'  => $this->request->getPost('name'),
            'major' => $this->request->getPost('major'),
            'nim'   => $this->request->getPost('nim'),
        ];

        session()->set('mahasiswa_views', $mahasiswa_views);

        return redirect()->to('/mahasiswa_views');
    }
}

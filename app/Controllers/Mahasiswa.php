<?php

namespace App\Controllers;

use App\Controllers\BaseController;     
use App\Models\MahasiswaModel;
use CodeIgniter\HTTP\ResponseInterface;

class Mahasiswa extends BaseController
{
  // Fungsi untuk menampilkan halaman utama (View)
    public function index()
    {
        return view('mahasiswa_view');
    }

    // Fungsi untuk mengambil data dan mengembalikannya dalam bentuk JSON
    public function getData()
    {
        $model = new MahasiswaModel();
        $data  = $model->findAll();

        // Mengembalikan array $data langsung sebagai JSON
        return $this->response->setJSON($data);
    }

    // Fungsi untuk menyimpan data
    public function simpan()
    {
        $model = new MahasiswaModel();

        $model->insert([
            'nama'  => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi')
        ]);

        // Mengembalikan respons sukses berstandar JSON (Bukan echo)
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data berhasil disimpan!'
        ]);
    }
}

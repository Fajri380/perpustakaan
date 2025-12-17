<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AnggotaController extends BaseController
{
    public function index()
    {
        $model = new \App\Models\AnggotaModel();
        $data['anggota'] = $model->getanggota();
        return view('anggota/index', $data);
    }

    public function create()
    {
        //menarik halaman form tambah data
        $kategoriModel = new \App\Models\AnggotaModel(); //menghubungkan file model ke controller
        $data = [
            'title'    => 'Anggota',
            'subtitle' => 'Tambah Data Anggota',
        ];

        return view('anggota/create', $data); //menampilkan halaman form tambah data
    }

    public function insert()
    {
        //mengirimkan data ke database
        $bukuModel = new \App\Models\AnggotaModel(); //menghubungkan file model ke controller

        $bukuModel->insert([
            'nama'         => $this->request->getPost('nama'),
            'email'        => $this->request->getPost('email'),
            'alamat'       => $this->request->getPost('alamat'),
        ]);
        
        // mengembalikan ke index buku dengan flash massage "success" padda main.php
        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil disimpan'); //mengalihkan halaman ke anggota/index.php
    }

    public function edit($id)
    {
        $AnggotaModel = new \App\Models\ANggotaModel();

        $data = [
            'title'     => 'Anggota',
            'subtitle'  => 'Edit Data Anggota',
            'anggota'      => $AnggotaModel->find($id),
        ];

        return view('anggota/edit', $data);
    }

    public function update($id)
    {
        $AnggotaModel = new \App\Models\BukuModel();

        $AnggotaModel->update($id, [
            'judul' => $this->request->getPost('judul'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'pengarang' => $this->request->getPost('pengarang'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        ]);

        return redirect()->to('/buku')->with('success', 'Data Buku Berhasil Diupdete');
    }

    public function delete($id)
    {
        $bukuModel = new \App\Models\BukuModel();

        $buku = $bukuModel->find($id);
        if(!$buku){
            throw PageNotFoundException::forPageNotFound('Data BUku Tidak Ditemukan');
        }

        $bukuModel->delete($id);
        return redirect()->to('/buku')->with('success', 'Data Buku Berhasil Dihapus');
    }
}

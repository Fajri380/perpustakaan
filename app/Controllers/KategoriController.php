<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class KategoriController extends BaseController
{
    public function index()
    {
        $model = new \App\Models\KategoriModel();
        // $data['kategori'] = $model->getkategori();
        $data = [
            'title'     => 'Kategori',
            'subtitle'  => "Data Kategori",
            'kategori'  => $model->paginate(10, 'kategori'),
            'pager'     => $model->pager,
            'perPage'   => 10,
        ];
        return view('kategori/index', $data);
    }

    public function create()
    {
        //menarik halaman form tambah data
        $kategoriModel = new \App\Models\KategoriModel(); //menghubungkan file model ke controller
        $data = [
            'title'    => 'Kategori',
            'subtitle' => 'Tambah Data Kategori',
        ];

        return view('kategori/create', $data); //menampilkan halaman form tambah data
    }

    public function insert()
    {
        //mengirimkan data ke database
        $kategoriModel = new \App\Models\KategoriModel(); //menghubungkan file model ke controller

        $kategoriModel->insert([
            'name_kategori' => $this->request->getPost('name_kategori'),
        ]);
        
        // mengembalikan ke index buku dengan flash massage "success" padda main.php
        return redirect()->to('/kategori')->with('success', 'Data kategori berhasil disimpan'); //mengalihkan halaman ke kategori/index.php
    }

    public function edit($id)
    {
        $bukuModel = new \App\Models\BukuModel();
        $kategoriModel = new \App\Models\KategoriModel();

        $data = [
            'title'     => 'Kategori',
            'subtitle'  => 'Edit Data Kategori',
            'kategori'  => $kategoriModel->findAll(),
        ];

        return view('kategori/edit', $data);
    }

    public function update($id)
    {
        $kategotiModel = new \App\Models\KategoriModel();

        $kategoriModel->update($id, [
            'name_kategori' => $this->request->getPost('name_kategori'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Data Buku Berhasil Diupdete');
    }

    public function delete($id)
    {
        $kategoriModel = new \App\Models\KategoriModel();

        $kategori = $kategoriModel->find($id);
        if(!$kategori){
            throw PageNotFoundException::forPageNotFound('Data BUku Tidak Ditemukan');
        }

        $kategoriModel->delete($id);
        return redirect()->to('/kategori')->with('success', 'Data Buku Berhasil Dihapus');
    }
}

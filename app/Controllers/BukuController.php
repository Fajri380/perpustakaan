<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class BukuController extends BaseController
{
    public function index()
    {
        //menampilkan seluruh data buku tanpa join table
        $bukuModel = new \App\Models\BukuModel(); //menghubungkan file model ke controller
        // $data['buku'] = $bukuModel->getbuku(10, 'buku'); //SELECT * FROM BUKU
        $data = [
            'title'     => 'Boku',
            'subtitle'  => "Data Buku",
            'buku'      => $bukuModel->getBuku(10, 'buku'),
            'pager'     => $bukuModel->pager,
            'perPage'   => 10,
        ];

        return view('buku/index', $data);//mengirimakan data buku ke folder buku/index.php
    }

    public function create()
    {
        //menarik halaman form tambah data
        $kategoriModel = new \App\Models\KategoriModel(); //menghubungkan file model ke controller
        $data = [
            'title'    => 'Buku',
            'subtitle' => 'Tambah Data Buku',
            'kategori' => $kategoriModel->findAll() //SELECT * FROM KATEGORI
        ];

        return view('buku/create', $data); //menampilkan halaman form tambah data
    }

    public function insert()
    {
        //mengirimkan data ke database
        $bukuModel = new \App\Models\BukuModel(); //menghubungkan file model ke controller

        $bukuModel->insert([
            'judul'         => $this->request->getPost('judul'),
            'id_kategori'   => $this->request->getPost('id_kategori'),
            'pengarang'     => $this->request->getPost('pengarang'),
            'tahun_terbit'  => $this->request->getPost('tahun_terbit'),
        ]);
        
        // mengembalikan ke index buku dengan flash massage "success" padda main.php
        return redirect()->to('/buku')->with('success', 'Data buku berhasil disimpan'); //mengalihkan halaman ke buku/index.php
    }

    public function edit($id)
    {
        $bukuModel = new \App\Models\BukuModel();
        $kategoriModel = new \App\Models\KategoriModel();

        $data = [
            'title'     => 'Buku',
            'subtitle'  => 'Edit Data Buku',
            'buku'      => $bukuModel->find($id),
            'kategori'  => $kategoriModel->findAll(),
        ];

        return view('buku/edit', $data);
    }

    public function update($id)
    {
        $bukuModel = new \App\Models\BukuModel();

        $bukuModel->update($id, [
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

    // public function index()
    // {
    //     // menampilkan seluruh data buku dengan join table model
        
    //     $buku = new \App\Models\BukuModel(); //menghubungkan file model ke controller
    //     $data['buku'] = $buku   ->getBuku(); //SELECT * FROM BUKU JOIN KATEGORI
    //     return view('buku/index', $data); //mengirimkan data buku ke folder buku/index.php
    // }

}
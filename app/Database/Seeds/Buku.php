<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Buku extends Seeder
{
    public function run()
    {
        $data = [
            [
                'judul'=>'Pemrogram PHP Moder', 
                'id_kategori' => 2, 
                'pengarang' => 'Andi Setiawean', 
                'tahun_terbit' => 2020
            ],
            
            [
                'judul'=> 'Dasar-Dasar Sains', 
                'id_kategori' => 3, 
                'pengarang' => 'Rahmawati', 
                'tahun_terbit' => 2019 
            ],
            
            [
                'judul'=>'Sejarah Nusantara', 
                'id_kategori' => 4, 
                'pengarang' => 'Budi Santoso', 
                'tahun_terbit' => 2018
            ],
        ];
        
        $this->db->table('buku')->insertBatch($data);
    }
}
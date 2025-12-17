<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSedder extends Seeder
{
    public function run()
    {
        $data = [
            ['name_kategori'=>'Novel'],
            ['name_kategori'=>'Tekonologi'],
            ['name_kategori'=>'Sains'],
            ['name_kategori'=>'Sejarah'],
            ['name_kategori'=>'Bisnis'],
        ];
        
        $this->db->table('kategori')->insertBatch($data);
    }
}
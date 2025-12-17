<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Anggota extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'=>'Siti Aisyah', 
                'email' => 'aisyah@example.com', 
                'alamat' => 'Jl.Melati No.10', 
            ],
            
            [
                'nama'=>'Dewi Pratama', 
                'email' => 'dewi@example.com', 
                'alamat' => 'Jl.Cemara No.5', 
            ],
            
            [
                'nama'=>'Iqbal Ardiansyah', 
                'email' => 'iqbalh@example.com', 
                'alamat' => 'Jl.Anggerek No.7', 
            ],
        ];
        
        $this->db->table('anggota')->insertBatch($data);
    }
}
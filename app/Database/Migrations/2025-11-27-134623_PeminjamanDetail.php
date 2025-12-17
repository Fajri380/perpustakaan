<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PeminjamanDetail extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_peminjaman'       => [
                'type'       => 'INT',
                'unsigned'   => true,
            ],
            'id_buku'       => [
                'type'       => 'INT',
                'unsigned'   => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_peminjaman', 'peminjaman', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_buku', 'buku', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('peminjaman_detail');
    }

    public function down()
    {
        $this->forge->dropTable('peminjaman_detail');
    }
}

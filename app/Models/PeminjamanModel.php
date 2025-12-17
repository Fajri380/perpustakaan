<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_anggota',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    public function getpeminjaman()
    {
        return $this->select('peminjaman.*, anggota.nama as nama_anggota')
                    ->join('anggota', 'anggota.id = peminjaman.id_anggota')
                    ->findAll();
    }
}
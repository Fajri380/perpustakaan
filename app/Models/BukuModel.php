<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuMOdel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'judul',
        'id_kategori',
        'pengarang',
        'tahun_terbit',
        'cover'
    ];

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = true;

    public function getBuku($perPage, $group)
    {
        return $this->select('buku.*, kategori.name_kategori')
            ->join('kategori','kategori.id = buku.id_kategori')
            ->paginate($perPage, $group);
    }
}
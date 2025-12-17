<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $currentPage = $pager->getCurrentPage('buku');
    $perPage = $perPage ?? 10;
    $noAwal = 1 + ($perPage * ($currentPage - 1));
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Buku</h4>
    <a href="<?= base_url('buku/create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Buku
    </a>
</div>

<div class="card">
    <div class="card-body p-3">
        <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
                <tr class="table-center">
                    <th>No</th>
                    <th>Judul</th>
                    <th>Nama Kategori</th>
                    <th>Pengarang</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = $noAwal; ?>
                <?php foreach($buku as $i => $row): ?>
                <tr class="table-center">
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['judul']); ?></td>
                    <td><?= esc($row['name_kategori']); ?></td>
                    <td><?= esc($row['pengarang']); ?></td>
                    <td><?= esc($row['tahun_terbit']); ?></td>
                    <td>
                        <a href="<?= base_url('buku/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">
                            EDIT
                        </a>
                        <a href="<?= base_url('buku/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin Hapus Data?')">
                            HAPUS
                        </a>
                    </td>
                </tr>
                <?php endforeach ?>
                <?php if(empty($buku)) : ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum Ada Data Buku</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="mt-3">
            <?= $pager->links('buku', 'bootsrap') ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
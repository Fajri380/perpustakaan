<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Peminjaman</h4>
    <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Peminjaman
    </a>
</div>

<div class="card">
    <div class="card-body p-3">
        <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
                <tr class="table-center">
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($peminjaman as $i => $row): ?>
                <tr class="table-center">
                    <td><?= $i + 1; ?></td>
                    <td><?= esc($row['nama']); ?></td>
                    <td><?= esc($row['tanggal_pinjam']); ?></td>
                    <td><?= esc($row['status']); ?></td>
                    <td>
                        <a href="<?= base_url('peminjaman/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">
                            EDIT
                        </a>
                        <a href="<?= base_url('peminjaman/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin Hapus Data?')">
                            HAPUS
                        </a>
                    </td>
                </tr>
                <?php endforeach ?>
                <?php if(empty($peminjaman)) : ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum Ada Data Peminjaman</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
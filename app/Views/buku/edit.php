<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Ubah Buku</h4>
    <a href="<?= base_url('buku') ?>" class="btn btn-success btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-3">
        <form action="<?= base_url('buku/update/' . $buku['id']) ?>" method="post">
            <?= csrf_field() ?>
            <!-- Judul -->
            <div class="mb-3">
                <label class="form-label" placeholder="">Judul Buku</label>
                <input type="text" name="judul" class="form-control" value="<?= $buku['judul'] ?>" required>
            </div>

            <!-- Kategori -->
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <select name="id_kategori" class="form-select" required>
                    <option value=""> - Pilih Nama Kategori</option>
                    <?php foreach ($kategori as $data) : ?>
                        <option value="<?= $data['id'] ?>" <?= $buku['id_kategori'] == $data ['id'] ? 'selected' : '' ?>>
                            <?= $data['name_kategori']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Pengarang -->
            <div class="mb-3">
                <label class="form-label">Pengarang</label>
                <input type="text" name="pengarang" class="form-control" value="<?= $buku ['pengarang'] ?>" >
            </div>

            <!-- Tahun Terbit -->
            <div class="mb-3">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" required class="form-control" value="<?= $buku ['tahun_terbit']; ?>">
            </div>

            <!-- tombol simpan dan reset -->
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
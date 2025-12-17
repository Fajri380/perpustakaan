<?php
    $segment = service('uri')->getSegment(1);
?>

<div class='sidebar d-flex flex-column'>
    <div class='sidebar-header'>
        <div class='brand'>Perpustakaan</div>
        <div class='brand-sub'>MI-04421</div>
    </div>

    <nav class='mt-2 flex-grow-1'>
        <ul class='nav flex-column px-2'>
            <li class='nav-item'>
                <a href="<?= base_url('/') ?>" class="nav-link <?= $segment == '' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
            </li>

            <li class='nav-item'>
                <a href="<?= base_url('buku') ?>" class="nav-link <?= $segment == 'buku' ? 'active' : '' ?>">
                    <i class="bi bi-book-half me-1"></i> Buku
                </a>
            </li>

            <li class='nav-item'>
                <a href="<?= base_url('kategori') ?>" class="nav-link <?= $segment == 'kategori' ? 'active' : '' ?>">
                    <i class="bi bi-tags me-1"></i> Kategori
                </a>
            </li>

            <li class='nav-item'>
                <a href="<?= base_url('anggota') ?>" class="nav-link <?= $segment == 'anggota' ? 'active' : '' ?>">
                    <i class="bi bi-people me-1"></i> Anggota
                </a>
            </li>

            <li class='nav-item'>
                <a href="<?= base_url('peminjaman') ?>" class="nav-link <?= $segment == 'peminjaman' ? 'active' : '' ?>">
                    <i class="bi bi-arrow-left-right me-1"></i> Peminjaman
                </a>
            </li>
        </ul>
    </nav>

    <div class="px-3 py-2 small-text text-light border-top border-secondary">
        &copy; <?= date('Y') ?> Perpustakaan
    </div>
</div>
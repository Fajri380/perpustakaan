<?=$this->include('layout/header');?>

<div class="layout-wrapper">
    <!-- sidebar -->
    <?=$this->include('layout/sidebar');?>

    <!-- main area -->
    <div class="main-area">

        <!-- topbar -->
        <nav class="topbar py-2">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <div>
                    <div class="page-title">
                        <?= $subtitle ?? ($title ?? 'Dashboard'); ?>
                    </div>

                    <div class="small text-muted">
                        Sistem Manajemen Perpustakaan
                    </div>
                </div>
                <div class="small text-muted">
                    Halo, <strong>Admin</strong>
                </div>
            </div>
        </nav>
        <!-- content wrapper -->
        <div class="content-wrapper">
            <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success'); ?>
            </div>
            <?php endif; ?>
            <?=$this->renderSection('content');?>
        </div>

        <!-- footer -->
        <?= $this->include('layout/footer'); ?>
    </div>
</div>
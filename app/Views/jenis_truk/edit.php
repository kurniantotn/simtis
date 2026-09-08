<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit"></i> Edit Jenis Truk</h4>
    <a href="<?= base_url('jenis-truk') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card" style="max-width: 500px;">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Jenis Truk</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('jenis-truk/prosesEdit/' . $jenisTruk['id_jenis_truk']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Jenis Truk <span class="text-danger">*</span></label>
                <input type="text" name="nama_jenis_truk" class="form-control" value="<?= old('nama_jenis_truk', $jenisTruk['nama_jenis_truk']) ?>">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                </button>
                <a href="<?= base_url('jenis-truk') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> BATAL
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

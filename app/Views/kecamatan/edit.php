<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit"></i> Edit Kecamatan</h4>
    <a href="<?= base_url('kecamatan') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="card" style="max-width: 500px;">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Kecamatan</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('kecamatan/prosesEdit/' . $kecamatan['id']) ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Kecamatan <span class="text-danger">*</span></label>
                <input type="text" name="nama_kecamatan" class="form-control" value="<?= old('nama_kecamatan', $kecamatan['nama_kecamatan']) ?>">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                </button>
                <a href="<?= base_url('kecamatan') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> BATAL
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>        
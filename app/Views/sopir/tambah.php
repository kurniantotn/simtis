<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-plus"></i> Tambah Sopir</h4>
    <a href="<?= base_url('sopir') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<!-- ✅ Alert Error Custom -->
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- ✅ Tampilkan Semua Validation Errors -->
<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <h5><i class="fas fa-exclamation-triangle"></i> Data belum lengkap:</h5>
        <ul class="mb-0 mt-2">
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h5 class="mb-0">Form Tambah Sopir</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('sopir/proses') ?>" method="POST">
            <?= csrf_field() ?>
            
            <!-- ✅ Nama Sopir dengan Error -->
            <div class="mb-3">
                <label class="form-label">Nama Sopir <span class="text-danger">*</span></label>
                <input type="text" name="nama_sopir" 
                    class="form-control <?= isset($errors['nama_sopir']) ? 'is-invalid' : '' ?>" 
                    placeholder="Contoh: Budi Santoso" 
                    value="<?= old('nama_sopir') ?>">
                <?php if (isset($errors['nama_sopir'])): ?>
                    <div class="invalid-feedback"><?= $errors['nama_sopir'] ?></div>
                <?php endif; ?>
            </div>

            <!-- ✅ Nomor Handphone dengan Error -->
            <div class="mb-3">
                <label class="form-label">Nomor Handphone <span class="text-danger">*</span></label>
                <input type="text" name="nomor_handphone" 
                    class="form-control <?= isset($errors['nomor_handphone']) ? 'is-invalid' : '' ?>" 
                    placeholder="Contoh: 081234567890" 
                    value="<?= old('nomor_handphone') ?>">
                <?php if (isset($errors['nomor_handphone'])): ?>
                    <div class="invalid-feedback"><?= $errors['nomor_handphone'] ?></div>
                <?php endif; ?>
            </div>

            <!-- ✅ Pilih Truk (Opsional) -->
            <div class="mb-3">
                <label class="form-label">Pilih Truk (Opsional)</label>
                <select name="id_truck" class="form-select">
                    <option value="">-- Belum Ada Truk --</option>
                    <?php if (!empty($trucks)): ?>
                        <?php foreach ($trucks as $truck): ?>
                        <option value="<?= $truck['id'] ?>" <?= old('id_truck') == $truck['id'] ? 'selected' : '' ?>>
                            <?= esc($truck['nomor_polisi']) ?> - <?= esc($truck['jenis']) ?> (<?= number_format($truck['kapasitas'], 0, ',', '.') ?> Kg)
                        </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <small class="text-muted">Kosongkan jika sopir belum punya truck</small>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> SIMPAN
                </button>
                <a href="<?= base_url('sopir') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> BATAL
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>        
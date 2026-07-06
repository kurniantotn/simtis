<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit"></i> Edit User</h4>
    <a href="<?= base_url('/user') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h5 class="mb-0">Form Edit User</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('/user/prosesEdit/' . $user['id']) ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" value="<?= old('nama', $user['nama']) ?>">
                <?php if (session()->getFlashdata('validation')): ?>
                    <small class="text-danger"><?= session()->getFlashdata('validation')->getError('nama') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" value="<?= old('email', $user['email']) ?>">
                <?php if (session()->getFlashdata('validation')): ?>
                    <small class="text-danger"><?= session()->getFlashdata('validation')->getError('email') ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Role / Jabatan <span class="text-danger">*</span></label>
                <select name="role" class="form-select">
                    <option value="">-- Pilih Role --</option>
                    <?php if (!empty($roles)): ?>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['nama'] ?>" <?= old('role', $user['role']) == $r['nama'] ? 'selected' : '' ?>>
                                <?= strtoupper($r['nama']) ?> - <?= $r['keterangan'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <?php if (session()->getFlashdata('validation')): ?>
                    <small class="text-danger"><?= session()->getFlashdata('validation')->getError('role') ?></small>
                <?php endif; ?>
            </div>

            <hr>
            <p class="text-muted small">
                <i class="fas fa-info-circle"></i> 
                Kosongkan bagian password jika tidak ingin mengubah password
            </p>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="konfirm_password" class="form-control" placeholder="Tulis ulang password baru">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                </button>
                <a href="<?= base_url('/user') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> BATAL
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>         
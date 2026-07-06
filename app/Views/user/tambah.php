<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Tambah User</h4>
    <a href="<?= base_url('/user') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="<?= base_url('/user/proses') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" value="<?= old('nama') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" value="<?= old('email') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Role / Jabatan</label>
                <select name="role" class="form-select">
                    <option value="">-- Pilih Role --</option>
                    <?php if (!empty($roles)): ?>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['nama'] ?>" <?= old('role') == $r['nama'] ? 'selected' : '' ?>>
                                <?= strtoupper($r['nama']) ?> - <?= $r['keterangan'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="konfirm_password" class="form-control" placeholder="Tulis ulang password">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">SIMPAN</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>  
        
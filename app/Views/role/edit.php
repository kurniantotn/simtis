<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit"></i> Edit Role</h4>
    <a href="<?= base_url('/role') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="<?= base_url('/role/prosesEdit/' . $role['id']) ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Role</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: bendahara" value="<?= old('nama', $role['nama']) ?>">
                <small class="text-muted">Gunakan huruf kecil tanpa spasi</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Bendahara Pengeluaran" value="<?= old('keterangan', $role['keterangan']) ?>">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">UPDATE</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>  
       
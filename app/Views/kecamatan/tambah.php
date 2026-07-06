
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-plus"></i> Tambah Kecamatan</h4>
    <a href="<?= base_url('kecamatan') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 500px;">
    <div class="card-header">
        <h5 class="mb-0">Form Tambah Kecamatan</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('kecamatan/proses') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Kecamatan <span class="text-danger">*</span></label>
                <input type="text" name="nama_kecamatan" class="form-control" placeholder="Contoh: Tanah Abang" value="<?= old('nama_kecamatan') ?>">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> SIMPAN
                </button>
                <a href="<?= base_url('kecamatan') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> BATAL
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>           
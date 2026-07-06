
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-plus"></i> Tambah Truk</h4>
    <a href="<?= base_url('/truck') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h5 class="mb-0">Form Tambah Truk</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('/truck/proses') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nomor Polisi <span class="text-danger">*</span></label>
                <input type="text" name="nomor_polisi" class="form-control" placeholder="Contoh: B 1234 ABC" value="<?= old('nomor_polisi') ?>">
                <small class="text-muted">Contoh: B 1234 ABC</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Truk <span class="text-danger">*</span></label>
                <select name="jenis" class="form-select">
                    <option value="">-- Pilih Jenis Truk --</option>
                    <option value="Truk Bak Terbuka" <?= old('jenis') == 'Truk Bak Terbuka' ? 'selected' : '' ?>>Truk Bak Terbuka</option>
                    <option value="Truk Box" <?= old('jenis') == 'Truk Box' ? 'selected' : '' ?>>Truk Box</option>
                    <option value="Truk Tangki" <?= old('jenis') == 'Truk Tangki' ? 'selected' : '' ?>>Truk Tangki</option>
                    <option value="Truk Dump" <?= old('jenis') == 'Truk Dump' ? 'selected' : '' ?>>Truk Dump</option>
                    <option value="Truk Wingbox" <?= old('jenis') == 'Truk Wingbox' ? 'selected' : '' ?>>Truk Wingbox</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas (Kg) <span class="text-danger">*</span></label>
                <input type="number" name="kapasitas" class="form-control" placeholder="Contoh: 5000" value="<?= old('kapasitas') ?>">
                <small class="text-muted">Kapasitas dalam satuan Kg</small>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> SIMPAN
                </button>
                <a href="<?= base_url('/truck') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> BATAL
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>         
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit"></i> Edit Truk</h4>
    <a href="<?= base_url('/truck') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

    <div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Truk</h5>
    </div>
        <div class="card-body">
            <form action="<?= base_url('truck/prosesEdit/' . $truck['id']) ?>" method="POST">
                <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nomor Polisi <span class="text-danger">*</span></label>
                <input type="text" name="nomor_polisi" class="form-control" value="<?= old('nomor_polisi', $truck['nomor_polisi']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Truk <span class="text-danger">*</span></label>
                <select name="jenis" class="form-select">
                    <option value="">-- Pilih Jenis Truk --</option>
                    <?php if (!empty($jenisTruks)): ?>
                        <?php foreach ($jenisTruks as $jenisTruk): ?>
                            <option value="<?= $jenisTruk['nama_jenis_truk'] ?>" <?= old('jenis', $truck['jenis']) == $jenisTruk['nama_jenis_truk'] ? 'selected' : '' ?>>
                                <?= $jenisTruk['nama_jenis_truk'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>-- Belum ada data jenis truk --</option>
                    <?php endif; ?>
                </select>
                <?php if (empty($jenisTruks)): ?>
                    <small class="text-danger">
                        Data jenis truk masih kosong. Tambahkan dulu di menu
                        <a href="<?= base_url('jenis-truk/tambah') ?>">Master &raquo; Jenis Truk</a>.
                    </small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas (Kg) <span class="text-danger">*</span></label>
                <input type="number" name="kapasitas" class="form-control" value="<?= old('kapasitas', $truck['kapasitas']) ?>">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                </button>
                <a href="<?= base_url('/truck') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> BATAL
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
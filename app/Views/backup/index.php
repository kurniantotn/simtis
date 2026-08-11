<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-hdd"></i> Backup & Restore Data</h4>
</div>
<div class="row">
    <!-- Kolom Backup -->
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-download"></i> Backup Data</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Buat cadangan seluruh data (struktur + isi tabel) dalam format file <code>.sql</code>.</p>

                <a href="<?= base_url('backup/unduh') ?>" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-file-download"></i> Download Backup Sekarang
                </a>

                <form action="<?= base_url('backup/simpan') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-save"></i> Backup & Simpan di Server
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-archive"></i> Daftar Backup Tersimpan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <?php if (empty($files)): ?>
                    <p class="text-muted text-center p-3 mb-0">Belum ada backup tersimpan di server.</p>
                <?php else: ?>                
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>File</th>
                                <th>Ukuran</th>
                                <th>Tanggal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($files as $f): ?>
                            <tr>
                                <td class="small"><?= $f['nama'] ?></td>
                                <td class="small"><?= $f['ukuran'] ?></td>
                                <td class="small"><?= $f['tanggal'] ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('backup/download/' . $f['nama']) ?>" class="btn btn-sm btn-success" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-warning"
                                            onclick="restoreDariServer('<?= $f['nama'] ?>')" title="Restore">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    <a href="<?= base_url('backup/hapus/' . $f['nama']) ?>" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus file backup ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Restore -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-upload"></i> Restore Data</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-danger">
                    <strong><i class="fas fa-exclamation-triangle"></i> Perhatian!</strong>
                    Proses restore akan <strong>menghapus seluruh data yang ada saat ini</strong> dan menggantinya
                    dengan isi file backup. Tindakan ini <strong>tidak bisa dibatalkan</strong>. Pastikan Anda sudah
                    membuat backup terbaru sebelum melanjutkan.
                </div>

                <form action="<?= base_url('backup/restore') ?>" method="post" enctype="multipart/form-data" id="formRestore">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Pilih File Backup (.sql)</label>
                        <input type="file" name="file_backup" class="form-control" accept=".sql" required>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="konfirmasi" value="1" id="konfirmasiUpload" required>
                        <label class="form-check-label" for="konfirmasiUpload">
                            Saya paham dan yakin ingin menimpa seluruh data dengan file ini.
                        </label>
                    </div>

                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin restore? Semua data saat ini akan tertimpa!')">
                        <i class="fas fa-upload"></i> Restore Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Form tersembunyi untuk restore dari file yang sudah ada di server -->
<form id="formRestoreServer" method="post" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="konfirmasi" value="1">
</form>

<script>
    function restoreDariServer(filename) {
        if (!confirm('Yakin ingin restore dari file "' + filename + '"? Semua data saat ini akan tertimpa!')) {
            return;
        }
        var form = document.getElementById('formRestoreServer');
        form.action = '<?= base_url('backup/restore-server/') ?>' + filename;
        form.submit();
    }
</script>
<?= $this->endSection() ?>
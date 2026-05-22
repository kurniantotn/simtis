<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit TPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Library Barcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        body { background: #f5f6fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; border-left: 4px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left-color: #3498db; color: white; }
        .kode-display { 
            background: #f8f9fa; 
            border: 2px dashed #3498db; 
            padding: 15px; 
            text-align: center; 
            border-radius: 10px;
        }
        .kode-input-group .form-control { border-right: none; }
        .kode-input-group .btn { border-left: none; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-0">
            <div class="text-center py-4 border-bottom border-secondary">
                <h5><i class="fas fa-school"></i> SIMTIS</h5>
            </div>
            <div class="mt-2">
                <a href="<?= base_url('dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a>
                <a href="<?= base_url('user') ?>"><i class="fas fa-users"></i> Data User</a>
                <a href="<?= base_url('role') ?>"><i class="fas fa-user-tag"></i> Pengaturan Role</a>
                <a href="<?= base_url('kecamatan') ?>"><i class="fas fa-map-marker-alt"></i> Data Kecamatan</a>
                <a href="<?= base_url('truck') ?>"><i class="fas fa-truck"></i> Data Truk</a>
                <a href="<?= base_url('sopir') ?>"><i class="fas fa-id-card"></i> Data Sopir</a>
                <a href="<?= base_url('tps') ?>" class="active"><i class="fas fa-trash-alt"></i> Data TPS</a>
                <a href="<?= base_url('timbangan') ?>"><i class="fas fa-weight-hanging"></i> Timbangan</a> 
                <a href="<?= base_url('laporan') ?>"><i class="fas fa-file-alt"></i> Laporan</a>
                <a href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-10" style="padding: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="fas fa-edit"></i> Edit TPS</h4>
                <a href="<?= base_url('tps') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-7">
                    <div class="card" style="max-width: 600px;">
                        <div class="card-header">
                            <h5 class="mb-0">Form Edit TPS</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('tps/prosesEdit/' . $tps['id']) ?>" method="POST">
                                <?= csrf_field() ?>
                                
                                <!-- Kode TPS dengan Tombol Generate -->
                                <div class="mb-3">
                                    <label class="form-label">Kode TPS</label>
                                    <div class="input-group kode-input-group">
                                        <!-- Input kode (readonly) -->
                                        <input type="text" name="kode" id="kodeInput" class="form-control" value="<?= $tps['kode'] ?? '' ?>" readonly>

                                        <!-- Display: TPS-00000001 -->
                                        <strong>Kode: <span id="kodeDisplay"><?= $tps['kode'] ?? '-' ?></span></strong>
                                        <button type="button" class="btn btn-outline-secondary" onclick="generateKodeBaru()" id="btnGenerate" title="Generate Kode Baru">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Klik tombol untuk generate kode baru</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama TPS <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_tps" class="form-control" value="<?= old('nama_tps', $tps['nama_tps']) ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <select name="kecamatan" class="form-select">
                                        <option value="">-- Pilih Kecamatan --</option>
                                        <?php if (!empty($kecamatans)): ?>
                                            <?php foreach ($kecamatans as $kec): ?>
                                            <option value="<?= $kec['nama_kecamatan'] ?>" <?= old('kecamatan', $tps['kecamatan']) == $kec['nama_kecamatan'] ? 'selected' : '' ?>>
                                                <?= $kec['nama_kecamatan'] ?>
                                            </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Pilih Sopir (Opsional)</label>
                                    <select name="id_sopir" class="form-select">
                                        <option value="">-- Pilih Sopir --</option>
                                        <?php if (!empty($sopirs)): ?>
                                            <?php foreach ($sopirs as $sopir): ?>
                                            <option value="<?= $sopir['id'] ?>" <?= old('id_sopir', $tps['id_sopir']) == $sopir['id'] ? 'selected' : '' ?>>
                                                <?= $sopir['nama_sopir'] ?> - <?= $sopir['nomor_polisi'] ?? '' ?><?= !empty($sopir['jenis']) ? ' (' . $sopir['jenis'] . ')' : '' ?>
                                            </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                                    </button>
                                    <a href="<?= base_url('tps') ?>" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> BATAL
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Preview Barcode -->
                <div class="col-md-5">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Kode Barcode</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="kode-display mb-3">
                                <svg id="barcode"></svg>
                            </div>
                            <div class="alert alert-info">
                                <strong>Kode: <span id="kodeDisplay"><?= $tps['kode'] ?? '-' ?></span></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Inisialisasi Barcode saat load halaman
    var kodeValue = "<?= $tps['kode'] ?? '' ?>";
    if(kodeValue) {
        JsBarcode("#barcode", kodeValue, {
            format: "CODE128",
            width: 2,
            height: 60,
            displayValue: true,
            fontSize: 14,
            margin: 10
        });
    }

    // Fungsi Generate Kode Baru via AJAX
    function generateKodeBaru() {
        var btn = document.getElementById('btnGenerate');
        var originalIcon = btn.innerHTML;
        
        // Tampilkan loading
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;
        
        fetch('<?= base_url('tps/generate-kode') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update input dan display
                document.getElementById('kodeInput').value = data.kode;
                document.getElementById('kodeDisplay').textContent = data.kode;
                
                // Update barcode
                JsBarcode("#barcode", data.kode, {
                    format: "CODE128",
                    width: 2,
                    height: 60,
                    displayValue: true,
                    fontSize: 14,
                    margin: 10
                });
                
                // Tampilkan pesan sukses (optional)
                console.log('Kode baru: ' + data.kode);
            } else {
                alert('Gagal generate kode');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat generate kode');
        })
        .finally(() => {
            // Kembalikan icon
            btn.innerHTML = originalIcon;
            btn.disabled = false;
        });
    }
</script>
</body>
</html>
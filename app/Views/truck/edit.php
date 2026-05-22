<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Truk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f5f6fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; border-left: 4px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left-color: #3498db; color: white; }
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
                <a href="<?= base_url('/dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a>
                <a href="<?= base_url('/user') ?>"><i class="fas fa-users"></i> Data User</a>
                <a href="<?= base_url('/role') ?>"><i class="fas fa-user-tag"></i> Pengaturan Role</a>
                <a href="<?= base_url('/kecamatan') ?>"><i class="fas fa-map-marker-alt"></i> Data Kecamatan</a>
                <a href="<?= base_url('/truck') ?>" class="active"><i class="fas fa-truck"></i> Data Truk</a>
                <a href="<?= base_url('/sopir') ?>"><i class="fas fa-id-card"></i> Data Sopir</a>
                <a href="<?= base_url('/tps') ?>"><i class="fas fa-trash-alt"></i> Data TPS</a>
                <a href="<?= base_url('/timbangan') ?>"><i class="fas fa-weight-hanging"></i> Timbangan</a> 
                <a href="<?= base_url('laporan') ?>"><i class="fas fa-file-alt"></i> Laporan</a>
                <a href="<?= base_url('/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-10" style="padding: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="fas fa-edit"></i> Edit Truk</h4>
                <a href="<?= base_url('/truck') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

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
                                <option value="Truk Bak Terbuka" <?= old('jenis', $truck['jenis']) == 'Truk Bak Terbuka' ? 'selected' : '' ?>>Truk Bak Terbuka</option>
                                <option value="Truk Box" <?= old('jenis', $truck['jenis']) == 'Truk Box' ? 'selected' : '' ?>>Truk Box</option>
                                <option value="Truk Tangki" <?= old('jenis', $truck['jenis']) == 'Truk Tangki' ? 'selected' : '' ?>>Truk Tangki</option>
                                <option value="Truk Dump" <?= old('jenis', $truck['jenis']) == 'Truk Dump' ? 'selected' : '' ?>>Truk Dump</option>
                                <option value="Truk Wingbox" <?= old('jenis', $truck['jenis']) == 'Truk Wingbox' ? 'selected' : '' ?>>Truk Wingbox</option>
                            </select>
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
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
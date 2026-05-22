<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f5f6fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; border-left: 4px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left-color: #3498db; color: white; }
        .btn-edit { color: #fff; background-color: #ffc107; border-color: #ffc107; }
        .btn-edit:hover { color: #000; background-color: #ffca2c; border-color: #ffca2c; }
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
                <a href="<?= base_url('/user') ?>" class="<?= $uri->getSegment(1) == 'user' ? 'active' : '' ?>"><i class="fas fa-users"></i> Data User</a>
                <a href="<?= base_url('/role') ?>"><i class="fas fa-user-tag"></i> Pengaturan Role</a>
                <a href="<?= base_url('/kecamatan') ?>"><i class="fas fa-map-marker-alt"></i> Data Kecamatan</a>
                <a href="<?= base_url('/truck') ?>"><i class="fas fa-truck"></i> Data Truk</a>
                <a href="<?= base_url('/sopir') ?>"><i class="fas fa-id-card"></i> Data Sopir</a>
                <a href="<?= base_url('/tps') ?>"><i class="fas fa-trash-alt"></i> Data TPS</a>
                <a href="<?= base_url('/timbangan') ?>"><i class="fas fa-weight-hanging"></i> Timbangan</a> 
                <a href="<?= base_url('laporan') ?>"><i class="fas fa-file-alt"></i> Laporan</a>
                <a href="<?= base_url('/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-10" style="padding: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="fas fa-users"></i> Data User</h4>
                <a href="<?= base_url('/user/tambah') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah User
                </a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Keterangan</th>
                                    <th>Tanggal</th>
                                    <th width="200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)): ?>
                                    <?php $no = 1; foreach ($users as $user): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td>
                                            <strong><?= $user['nama'] ?></strong>
                                            <?php if ($user['id'] == session()->get('id_user')): ?>
                                                <span class="badge bg-info ms-1">Anda</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $user['email'] ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?= strtoupper($user['role']) ?></span>
                                        </td>
                                        <td><?= $user['role_keterangan'] ?? '-' ?></td>
                                        <td><?= date('d-m-Y', strtotime($user['created_at'])) ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('/user/edit/' . $user['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            
                                            <?php if ($user['id'] != session()->get('id_user')): ?>
                                                <a href="<?= base_url('/user/hapus/' . $user['id']) ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus user <?= $user['nama'] ?>?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary" title="Tidak bisa hapus diri sendiri" disabled>
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada data user</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
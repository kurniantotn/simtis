<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan</title>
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
                <a href="<?= base_url('dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a>
                <a href="<?= base_url('user') ?>"><i class="fas fa-users"></i> Data User</a>
                <a href="<?= base_url('role') ?>"><i class="fas fa-user-tag"></i> Pengaturan Role</a>
                <a href="<?= base_url('kecamatan') ?>" class="<?= $uri->getSegment(1) == 'kecamatan' ? 'active' : '' ?>"><i class="fas fa-map-marker-alt"></i> Data Kecamatan</a>
                <a href="<?= base_url('truck') ?>"><i class="fas fa-truck"></i> Data Truk</a>
                <a href="<?= base_url('sopir') ?>"><i class="fas fa-id-card"></i> Data Sopir</a>
                <a href="<?= base_url('tps') ?>"><i class="fas fa-trash-alt"></i> Data TPS</a>
                <a href="<?= base_url('timbangan') ?>"><i class="fas fa-weight-hanging"></i> Timbangan</a> 
                <a href="<?= base_url('laporan') ?>"><i class="fas fa-file-alt"></i> Laporan</a>
                <a href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-10" style="padding: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="fas fa-map-marker-alt"></i> Data Kecamatan</h4>
                <a href="<?= base_url('kecamatan/tambah') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kecamatan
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
                                    <th>Nama Kecamatan</th>
                                    <th>Tanggal Ditambahkan</th>
                                    <th width="200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($kecamatans)): ?>
                                    <?php 
                                    // Hitung nomor menggunakan pager
                                    $perPage = 10;
                                    $page = $pager->getCurrentPage() ?? 1;
                                    $no = ($page - 1) * $perPage + 1;
                                    ?>
                                    <?php foreach ($kecamatans as $kecamatan): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><strong><?= $kecamatan['nama_kecamatan'] ?></strong></td>
                                        <td><?= date('d-m-Y', strtotime($kecamatan['created_at'])) ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('kecamatan/edit/' . $kecamatan['id']) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="<?= base_url('kecamatan/hapus/' . $kecamatan['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus kecamatan <?= $kecamatan['nama_kecamatan'] ?>?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada data kecamatan</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Sederhana -->
                    <?php 
                    // Cek apakah perlu menampilkan pagination
                    $total = $pager->getTotal() ?? 0;
                    $pageCount = ceil($total / $perPage);
                    ?>
                    <?php if ($pageCount > 1): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Halaman <?= $page ?> dari <?= $pageCount ?>
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <?php 
                                // Previous
                                $prevUri = $page > 1 ? ($page - 1) : null;
                                ?>
                                <?php if ($prevUri): ?>
                                <li class="page-item">
                                    <a href="<?= base_url('kecamatan?page=' . $prevUri) ?>" class="page-link">« Sebelumnya</a>
                                </li>
                                <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link">« Sebelumnya</span>
                                </li>
                                <?php endif; ?>

                                <?php 
                                // Loop halaman
                                for ($i = 1; $i <= $pageCount; $i++): 
                                ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a href="<?= base_url('kecamatan?page=' . $i) ?>" class="page-link"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>

                                <?php 
                                // Next
                                $nextUri = $page < $pageCount ? ($page + 1) : null;
                                ?>
                                <?php if ($nextUri): ?>
                                <li class="page-item">
                                    <a href="<?= base_url('kecamatan?page=' . $nextUri) ?>" class="page-link">Berikutnya »</a>
                                </li>
                                <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link">Berikutnya »</span>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
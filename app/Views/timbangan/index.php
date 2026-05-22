<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Timbangan</title>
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
                <a href="<?= base_url('kecamatan') ?>"><i class="fas fa-map-marker-alt"></i> Data Kecamatan</a>
                <a href="<?= base_url('truck') ?>"><i class="fas fa-truck"></i> Data Truk</a>
                <a href="<?= base_url('sopir') ?>"><i class="fas fa-id-card"></i> Data Sopir</a>
                <a href="<?= base_url('tps') ?>"><i class="fas fa-trash-alt"></i> Data TPS</a>
                <a href="<?= base_url('timbangan') ?>" class="active"><i class="fas fa-weight-hanging"></i> Timbangan</a>
                <a href="<?= base_url('laporan') ?>"><i class="fas fa-file-alt"></i> Laporan</a>
                <a href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-10" style="padding: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="fas fa-weight-hanging"></i> Data Timbangan</h4>
                <a href="<?= base_url('timbangan/tambah') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Ticket</th>
                                <th>TPS</th>
                                <th>Kecamatan</th>
                                <th>Sopir</th>
                                <th>Truck</th>
                                <th>Tgl/Jam 1</th>
                                <th>Tgl/Jam 2</th>
                                <th class="text-end">Berat 1</th>
                                <th class="text-end">Berat 2</th>
                                <th class="text-end">Netto</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Total</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($timbangan)): ?>
                                <?php $no = ($page - 1) * $perPage + 1; ?>
                                <?php foreach ($timbangan as $data): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><code><?= $data['ticket'] ?></code></td>
                                    <td><strong><?= $data['nama_tps'] ?? '-' ?></strong></td>
                                    <td><?= $data['kecamatan'] ?? '-' ?></td>
                                    <td><?= $data['nama_sopir'] ?? '-' ?></td>
                                    <td>
                                        <?php if (!empty($data['nomor_polisi'])): ?>
                                            <span class="badge bg-dark"><?= $data['nomor_polisi'] ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($data['tanggal_timbang1'])): ?>
                                            <?= $data['tanggal_timbang1'] ?> <?= $data['jam_timbang1'] ?? '' ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($data['tanggal_timbang2'])): ?>
                                            <?= $data['tanggal_timbang2'] ?> <?= $data['jam_timbang2'] ?? '' ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Berat 1 - Rata Kanan -->
                                    <td class="text-end"><?= number_format($data['berat1'] ?? 0, 0, ',', '.') ?></td>
                                    <!-- Berat 2 - Rata Kanan -->
                                    <td class="text-end">
                                        <?php if (!empty($data['berat2'])): ?>
                                            <?= number_format($data['berat2'], 0, ',', '.') ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Netto - Rata Kanan Bold -->
                                    <td class="text-end"><strong><?= number_format($data['berat_netto'] ?? 0, 0, ',', '.') ?></strong></td>
                                    <!-- Harga - Rata Kanan -->
                                    <td class="text-end"><?= number_format($data['harga'] ?? 0, 0, ',', '.') ?></td>
                                    <!-- Total - Rata Kanan Bold -->
                                    <td class="text-end"><strong><?= number_format($data['total'] ?? 0, 0, ',', '.') ?></strong></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('timbangan/edit/' . $data['id']) ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('timbangan/hapus/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="14" class="text-center">Belum ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <?php 
                    $pageCount = ceil($total / $perPage);
                    ?>
                    <?php if ($pageCount > 1): ?>
                    <div class="d-flex justify-content-between">
                        <div class="text-muted">Halaman <?= $page ?> dari <?= $pageCount ?></div>
                        <nav>
                            <ul class="pagination">
                                <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a href="<?= base_url('timbangan?page=' . $i) ?>" class="page-link"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
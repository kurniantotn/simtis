<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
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
<?= $this->endSection() ?>         
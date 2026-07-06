<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-user-tag"></i> Pengaturan Role</h4>
    <a href="<?= base_url('/role/tambah') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Role
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Role</th>
                    <th>Keterangan</th>
                    <th>Tanggal Dibuat</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($roles)): ?>
                    <?php $no = 1; foreach ($roles as $role): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= strtoupper($role['nama']) ?></strong>
                        </td>
                        <td><?= $role['keterangan'] ?? '-' ?></td>
                        <td><?= date('d-m-Y', strtotime($role['created_at'])) ?></td>
                            <td class="text-center">
                            <a href="<?= base_url('/role/edit/' . $role['id']) ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?= base_url('/role/hapus/' . $role['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus role ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">Belum ada role</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>         
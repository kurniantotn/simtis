<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-id-card"></i> Data Sopir</h4>
    <a href="<?= base_url('sopir/tambah') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Sopir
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
                    <th width="50">No</th>
                    <th>Nama Sopir</th>
                    <th>Nomor HP</th>
                    <th>Truk</th>
                    <th>Jenis Truk</th>
                    <th>Kapasitas</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sopirs)): ?>
                    <?php 
                    $no = ($page - 1) * $perPage + 1;
                    ?>
                    <?php foreach ($sopirs as $sopir): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><strong><?= $sopir['nama_sopir'] ?></strong></td>
                        <td><?= $sopir['nomor_handphone'] ?></td>
                        <td>
                            <?php if (!empty($sopir['nomor_polisi'])): ?>
                                <span class="badge bg-dark"><?= $sopir['nomor_polisi'] ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $sopir['jenis'] ?? '-' ?></td>
                        <td><?= isset($sopir['kapasitas']) ? number_format($sopir['kapasitas'], 0, ',', '.') . ' Kg' : '-' ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('sopir/edit/' . $sopir['id']) ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?= base_url('sopir/hapus/' . $sopir['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus <?= $sopir['nama_sopir'] ?>?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">Belum ada data sopir</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php 
        $pageCount = ceil($total / $perPage);
        ?>
        <?php if ($pageCount > 1): ?>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Halaman <?= $page ?> dari <?= $pageCount ?>
            </div>
            <nav>
                <ul class="pagination mb-0">
                    <?php $prevUri = $page > 1 ? ($page - 1) : null; ?>
                    <?php if ($prevUri): ?>
                    <li class="page-item">
                        <a href="<?= base_url('sopir?page=' . $prevUri) ?>" class="page-link">« Sebelumnya</a>
                    </li>
                    <?php else: ?>
                    <li class="page-item disabled">
                        <span class="page-link">« Sebelumnya</span>
                    </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a href="<?= base_url('sopir?page=' . $i) ?>" class="page-link"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>

                    <?php $nextUri = $page < $pageCount ? ($page + 1) : null; ?>
                    <?php if ($nextUri): ?>
                    <li class="page-item">
                        <a href="<?= base_url('sopir?page=' . $nextUri) ?>" class="page-link">Berikutnya »</a>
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
<?= $this->endSection() ?>
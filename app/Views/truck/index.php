<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-truck"></i> Data Truk</h4>
    <a href="<?= base_url('truck/tambah') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Truk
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
                    <th>Nomor Polisi</th>
                    <th>Jenis Truk</th>
                    <th>Kapasitas (Kg)</th>
                    <th>Tanggal</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($trucks)): ?>
                    <?php 
                    $perPage = 10;
                    $page = $pager->getCurrentPage() ?? 1;
                    $no = ($page - 1) * $perPage + 1;
                    ?>
                    <?php foreach ($trucks as $truck): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><strong><?= $truck['nomor_polisi'] ?></strong></td>
                        <td><?= $truck['jenis'] ?></td>
                        <td><?= number_format($truck['kapasitas'], 0, ',', '.') ?> Kg</td>
                        <td><?= date('d-m-Y', strtotime($truck['created_at'])) ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('truck/edit/' . $truck['id']) ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?= base_url('truck/hapus/' . $truck['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus <?= $truck['nomor_polisi'] ?>?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">Belum ada data truk</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php 
        $total = $pager->getTotal() ?? 0;
        $perPage = 10;
        $pageCount = ($perPage > 0 && $total > 0) ? ceil($total / $perPage) : 0;                    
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
                        <a href="<?= base_url('truck?page=' . $prevUri) ?>" class="page-link">« Sebelumnya</a>
                    </li>
                    <?php else: ?>
                    <li class="page-item disabled">
                        <span class="page-link">« Sebelumnya</span>
                    </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a href="<?= base_url('truck?page=' . $i) ?>" class="page-link"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>

                    <?php $nextUri = $page < $pageCount ? ($page + 1) : null; ?>
                    <?php if ($nextUri): ?>
                    <li class="page-item">
                        <a href="<?= base_url('truck?page=' . $nextUri) ?>" class="page-link">Berikutnya »</a>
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
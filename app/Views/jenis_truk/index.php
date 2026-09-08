<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-truck"></i> Data Jenis Truk</h4>
    <a href="<?= base_url('jenis-truk/tambah') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Jenis Truk
    </a>
</div>

<!-- Form Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= base_url('jenis-truk') ?>" method="GET" class="row g-3">
            <div class="col-md-8">
                <div class="search-box">
                    <input type="text" name="q" class="form-control"
                           placeholder="Cari nama jenis truk..."
                           value="<?= esc($q ?? '') ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url('jenis-truk') ?>" class="btn btn-secondary w-100">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<?php
// Hitung nomor menggunakan pager (didefinisikan di luar kondisi
// supaya tetap ada walau data masih kosong)
$perPage = $perPage ?? 10;
$page = $pager->getCurrentPage() ?? 1;
$no = ($page - 1) * $perPage + 1;
?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Jenis Truk</th>
                        <th>Tanggal Ditambahkan</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jenisTruks)): ?>
                        <?php foreach ($jenisTruks as $jenisTruk): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= $jenisTruk['nama_jenis_truk'] ?></strong></td>
                            <td><?= date('d-m-Y', strtotime($jenisTruk['created_at'])) ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('jenis-truk/edit/' . $jenisTruk['id_jenis_truk']) ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="<?= base_url('jenis-truk/hapus/' . $jenisTruk['id_jenis_truk']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus jenis truk <?= $jenisTruk['nama_jenis_truk'] ?>?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                <?= !empty($q) ? 'Data jenis truk tidak ditemukan' : 'Belum ada data jenis truk' ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Sederhana -->
        <?php
        $total = $pager->getTotal() ?? 0;
        $pageCount = $perPage > 0 ? ceil($total / $perPage) : 1;
        $qParam = !empty($q) ? '&q=' . urlencode($q) : '';
        ?>
        <?php if ($pageCount > 1): ?>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Halaman <?= $page ?> dari <?= $pageCount ?>
            </div>
            <nav>
                <ul class="pagination mb-0">
                    <?php
                    $prevUri = $page > 1 ? ($page - 1) : null;
                    ?>
                    <?php if ($prevUri): ?>
                    <li class="page-item">
                        <a href="<?= base_url('jenis-truk?page=' . $prevUri . $qParam) ?>" class="page-link">« Sebelumnya</a>
                    </li>
                    <?php else: ?>
                    <li class="page-item disabled">
                        <span class="page-link">« Sebelumnya</span>
                    </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a href="<?= base_url('jenis-truk?page=' . $i . $qParam) ?>" class="page-link"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>

                    <?php
                    $nextUri = $page < $pageCount ? ($page + 1) : null;
                    ?>
                    <?php if ($nextUri): ?>
                    <li class="page-item">
                        <a href="<?= base_url('jenis-truk?page=' . $nextUri . $qParam) ?>" class="page-link">Berikutnya »</a>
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
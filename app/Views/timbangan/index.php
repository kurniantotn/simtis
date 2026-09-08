<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-weight-hanging"></i> Data Timbangan</h4>
    <a href="<?= base_url('timbangan/tambah') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah
    </a>
</div>

<!-- Form Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= base_url('timbangan') ?>" method="GET" class="row g-3">
            <div class="col-md-8">
                <div class="search-box">
                    <input type="text" name="q" class="form-control"
                           placeholder="Cari ticket, TPS, kecamatan, sopir, atau nomor polisi truck..."
                           value="<?= esc($q ?? '') ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url('timbangan') ?>" class="btn btn-secondary w-100">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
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
                        <th width="130">Aksi</th>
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
                            <td class="text-end"><?= number_format($data['berat1'] ?? 0, 0, ',', '.') ?></td>
                            <td class="text-end">
                                <?php if (!empty($data['berat2'])): ?>
                                    <?= number_format($data['berat2'], 0, ',', '.') ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end"><strong><?= number_format($data['berat_netto'] ?? 0, 0, ',', '.') ?></strong></td>
                            <td class="text-end"><?= number_format($data['harga'] ?? 0, 0, ',', '.') ?></td>
                            <td class="text-end"><strong><?= number_format($data['total'] ?? 0, 0, ',', '.') ?></strong></td>
                            <td class="text-center">
                                <a href="<?= base_url('timbangan/struk/' . $data['id']) ?>" class="btn btn-sm btn-info" target="_blank" title="Cetak Struk">
                                    <i class="fas fa-print"></i>
                                </a>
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
        </div>

        <?php
        $pageCount = ceil($total / $perPage);
        $qParam = !empty($q) ? '&q=' . urlencode($q) : '';
        ?>
        <?php if ($pageCount > 1): ?>
        <div class="d-flex justify-content-between">
            <div class="text-muted">Halaman <?= $page ?> dari <?= $pageCount ?></div>
            <nav>
                <ul class="pagination">
                    <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a href="<?= base_url('timbangan?page=' . $i . $qParam) ?>" class="page-link"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
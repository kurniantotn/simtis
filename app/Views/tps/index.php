<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>        
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-trash-alt"></i> Data TPS</h4>
    <div>
        <button type="button" class="btn btn-success me-2" onclick="cetakSemua()">
            <i class="fas fa-print"></i> Cetak Semua
        </button>
        <a href="<?= base_url('tps/tambah') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah TPS
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- Form Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= base_url('tps') ?>" method="GET" class="row g-3">
            <div class="col-md-4">
                <div class="search-box">
                    <input type="text" name="q" class="form-control" placeholder="Cari nama TPS atau kode..." value="<?= $q ?? '' ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="kecamatan" class="form-select">
                    <option value="">Semua Kecamatan</option>
                    <?php if (!empty($kecamatan)): ?>
                        <?php foreach ($kecamatan as $k): ?>
                        <option value="<?= $k['nama_kecamatan'] ?>" <?= (isset($kecamatan_filter) && $kecamatan_filter == $k['nama_kecamatan']) ? 'selected' : '' ?>><?= $k['nama_kecamatan'] ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url('tps') ?>" class="btn btn-secondary w-100">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Kode</th>
                    <th>Nama TPS</th>
                    <th>Kecamatan</th>
                    <th>Sopir</th>
                    <th>Nomor HP</th>
                    <th>Truk</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tps)): ?>
                    <?php 
                    $no = 1;
                    ?>
                    <?php foreach ($tps as $data): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td>
                            <?php if (!empty($data['kode'])): ?>
                                <span class="badge bg-primary cursor-pointer" onclick="cetakBarcode('<?= $data['kode'] ?>', '<?= $data['nama_tps'] ?>')" title="Klik untuk cetak barcode">
                                    <?= $data['kode'] ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= $data['nama_tps'] ?></strong></td>
                        <td><?= $data['kecamatan'] ?? '-' ?></td>
                        <td><?= $data['nama_sopir'] ?? '<span class="text-muted">-</span>' ?></td>
                        <td><?= $data['nomor_handphone'] ?? '-' ?></td>
                        <td>
                            <?php if (!empty($data['nomor_polisi'])): ?>
                                <span class="badge bg-dark"><?= $data['nomor_polisi'] ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-success" onclick="cetakBarcode('<?= $data['kode'] ?? '' ?>', '<?= $data['nama_tps'] ?>')" title="Cetak Barcode">
                                <i class="fas fa-barcode"></i>
                            </button>
                            <a href="<?= base_url('tps/edit/' . $data['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= base_url('tps/hapus/' . $data['id']) ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus <?= $data['nama_tps'] ?>?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center">Belum ada data TPS</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php 
        $pageCount = ceil($total / $perPage);
        ?>
        <?php if ($pageCount > 1): ?>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">Halaman <?= $page ?> dari <?= $pageCount ?></div>
            <nav>
                <ul class="pagination mb-0">
                    <?php $prevUri = $page > 1 ? ($page - 1) : null; ?>
                    <?php if ($prevUri): ?>
                    <li class="page-item"><a href="<?= base_url('tps?page=' . $prevUri) ?>" class="page-link">« Sebelumnya</a></li>
                    <?php else: ?>
                    <li class="page-item disabled"><span class="page-link">« Sebelumnya</span></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>"><a href="<?= base_url('tps?page=' . $i) ?>" class="page-link"><?= $i ?></a></li>
                    <?php endfor; ?>

                    <?php $nextUri = $page < $pageCount ? ($page + 1) : null; ?>
                    <?php if ($nextUri): ?>
                    <li class="page-item"><a href="<?= base_url('tps?page=' . $nextUri) ?>" class="page-link">Berikutnya »</a></li>
                    <?php else: ?>
                    <li class="page-item disabled"><span class="page-link">Berikutnya »</span></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>
           
<script>
    // Fungsi Cetak Barcode Per TPS
    function cetakBarcode(kode, nama) {
        if (!kode || kode === '') {
            alert('Kode tidak tersedia!');
            return;
        }
        
        var printWindow = window.open('', '_blank', 'width=300,height=280,resizable=no');
        
        printWindow.document.write('<!DOCTYPE html>');
        printWindow.document.write('<html><head><title>Barcode TPS</title>');
        printWindow.document.write('<style>');
        printWindow.document.write('* { box-sizing: border-box; margin: 0; padding: 0; }');
        printWindow.document.write('body { font-family: Arial, sans-serif; margin: 0; padding: 10px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }');
        printWindow.document.write('.label { border: 1px solid #000; padding: 8px 12px; text-align: center; background: #fff; width: max-content; }');
        printWindow.document.write('.kode { font-size: 12px; font-weight: bold; margin-bottom: 2px; }');
        printWindow.document.write('.nama { font-size: 10px; margin-bottom: 6px; }');
        printWindow.document.write('@media print { body { padding: 0; } }');
        printWindow.document.write('</style></head><body>');
        
        printWindow.document.write('<div class="label">');
        printWindow.document.write('<div class="kode">' + kode + '</div>');
        printWindow.document.write('<div class="nama">' + nama + '</div>');
        printWindow.document.write('<svg id="barcode"></svg>');
        printWindow.document.write('</div>');
        
        printWindow.document.write('<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>');
        printWindow.document.write('<script>');
        printWindow.document.write('setTimeout(function() {');
        printWindow.document.write('    JsBarcode("#barcode", "' + kode + '", { format: "CODE128", width: 1.5, height: 35, displayValue: true, fontSize: 10, margin: 0 });');
        printWindow.document.write('    setTimeout(function() { window.print(); }, 300);');
        printWindow.document.write('}, 200);');
        printWindow.document.write('<\/script>');
        printWindow.document.write('</body></html>');
        
        printWindow.document.close();
    }

    // Fungsi Cetak Semua Barcode
    function cetakSemua() {
        var tpsData = <?= json_encode(array_map(function($d) {
            return ['kode' => $d['kode'] ?? '', 'nama' => $d['nama_tps'] ?? ''];
        }, $tps)) ?>;
        
        var validData = tpsData.filter(function(item) {
            return item.kode && item.kode !== '';
        });
        
        if (validData.length === 0) {
            alert('Tidak ada TPS dengan barcode!');
            return;
        }
        
        var printWindow = window.open('', '_blank', 'width=650,height=800');
        
        printWindow.document.write('<!DOCTYPE html>');
        printWindow.document.write('<html><head><title>Cetak Semua Barcode TPS</title>');
        printWindow.document.write('<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>');
        printWindow.document.write('<style>');
        printWindow.document.write('* { box-sizing: border-box; margin: 0; padding: 0; }');
        printWindow.document.write('body { font-family: Arial, sans-serif; padding: 10px; }');
        printWindow.document.write('h2 { text-align: center; margin: 0 0 10px 0; font-size: 14px; }');
        printWindow.document.write('.container { display: flex; flex-wrap: wrap; gap: 8px; }');
        printWindow.document.write('.label { width: calc(50% - 4px); min-width: 250px; border: 1px solid #000; padding: 6px 8px; text-align: center; background: #fff; page-break-inside: avoid; }');
        printWindow.document.write('.kode { font-size: 11px; font-weight: bold; margin-bottom: 2px; }');
        printWindow.document.write('.nama { font-size: 9px; margin-bottom: 4px; }');
        printWindow.document.write('@media print { body { padding: 5px; } }');
        printWindow.document.write('</style></head><body>');
        printWindow.document.write('<h2>Cetak Barcode TPS</h2>');
        printWindow.document.write('<div class="container">');
        
        validData.forEach(function(item, index) {
            printWindow.document.write('<div class="label"><div class="kode">' + item.kode + '</div><div class="nama">' + item.nama + '</div><svg id="barcode' + index + '"></svg></div>');
        });
        
        printWindow.document.write('</div>');
        printWindow.document.write('<script>');
        printWindow.document.write('setTimeout(function() {');
        validData.forEach(function(item, index) {
            printWindow.document.write('    JsBarcode("#barcode' + index + '", "' + item.kode + '", { format: "CODE128", width: 1.5, height: 30, displayValue: true, fontSize: 10, margin: 0 });');
        });
        printWindow.document.write('    setTimeout(function() { window.print(); }, 500);');
        printWindow.document.write('}, 200);');
        printWindow.document.write('<\/script>');
        printWindow.document.write('</body></html>');
        
        printWindow.document.close();
    }
</script>
<?= $this->endSection() ?> 
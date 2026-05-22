<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data TPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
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
                <a href="<?= base_url('tps') ?>" class="<?= $uri->getSegment(1) == 'tps' ? 'active' : '' ?>"><i class="fas fa-trash-alt"></i> Data TPS</a>
                <a href="<?= base_url('timbangan') ?>"><i class="fas fa-weight-hanging"></i> Timbangan</a> 
                <a href="<?= base_url('laporan') ?>"><i class="fas fa-file-alt"></i> Laporan</a>
                <a href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-10" style="padding: 20px;">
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
                                $no = ($page - 1) * $perPage + 1;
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
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
</body>
</html>
<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Timbangan</title>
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
                <h4><i class="fas fa-plus"></i> Tambah Timbangan</h4>
                <a href="<?= base_url('timbangan') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="row">
                <!-- Kolom Kiri: Scanner -->
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-barcode"></i> Scan TPS</h5>
                        </div>
                        <div class="card-body">
                            <div class="input-group mb-3">
                                <input type="text" id="barcodeInput" class="form-control" placeholder="Scan barcode TPS..." autofocus>
                                <button type="button" class="btn btn-success" onclick="cariTps()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <div id="hasilScan" class="alert alert-success d-none">
                                <strong>Ditemukan!</strong>
                                <div id="infoTps" class="small mt-1"></div>
                            </div>
                            <div id="hiddenError" class="alert alert-warning d-none">
                                <strong><span id="msgError">Tidak ketemu!</span></strong>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Data Terpilih</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0">
                                <tr><th>TPS</th><td id="displayTps">-</td></tr>
                                <tr><th>Sopir</th><td id="displaySopir">-</td></tr>
                                <tr><th>Truck</th><td id="displayTruck">-</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Form -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form action="<?= base_url('timbangan/proses') ?>" method="POST">
                                <?= csrf_field() ?>
                                
                                <!-- Hidden Fields -->
                                <input type="hidden" id="id_tps" name="id_tps">
                                <input type="hidden" id="id_truck" name="id_truck">
                                <input type="hidden" id="id_sopir" name="id_sopir">
                                <input type="hidden" id="berat1_db" name="berat1">
                                <input type="hidden" id="berat2_db" name="berat2">
                                <input type="hidden" id="berat_netto_db" name="berat_netto">
                                <input type="hidden" id="harga_db" name="harga">
                                <input type="hidden" id="total_db" name="total">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Ticket</label>
                                            <input type="text" name="ticket" class="form-control" value="TKT-<?= date('ymdHis') ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Relasi</label>
                                            <input type="text" name="relasi" class="form-control" placeholder="Relasi">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Tgl Timbang 1</label>
                                            <input type="date" name="tanggal_timbang1" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Jam Timbang 1</label>
                                            <input type="time" name="jam_timbang1" class="form-control" value="<?= date('H:i') ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Berat 1 (Kg)</label>
                                            <input type="text" id="berat1" class="form-control text-end" placeholder="0" required oninput="formatAngka(this); hitung()">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Tgl Timbang 2</label>
                                            <input type="date" name="tanggal_timbang2" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Jam Timbang 2</label>
                                            <input type="time" name="jam_timbang2" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Berat 2 (Kg)</label>
                                            <input type="text" id="berat2" class="form-control text-end" placeholder="0" oninput="formatAngka(this); hitung()">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Berat Netto (Kg)</label>
                                            <input type="text" id="berat_netto" class="form-control bg-light text-end" readonly placeholder="0">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Harga/Kg (Rp)</label>
                                            <input type="text" id="harga" class="form-control text-end" placeholder="0" required oninput="formatAngka(this); hitung()">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Total (Rp)</label>
                                            <input type="text" id="total" class="form-control bg-light text-end" readonly placeholder="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Keterangan..."></textarea>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save"></i> SIMPAN
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Data TPS dari PHP (dengan relasi sopir & truck)
    var tpsData = <?= json_encode(array_map(function($t) {
        return [
            'id' => $t['id'], 
            'nama_tps' => $t['nama_tps'], 
            'kode' => $t['kode'] ?? '', 
            'kecamatan' => $t['kecamatan'] ?? '',
            'id_sopir' => $t['id_sopir'] ?? null,
            'nama_sopir' => $t['nama_sopir'] ?? null,
            'nomor_handphone' => $t['nomor_handphone'] ?? null,
            'id_truck' => $t['id_truck'] ?? null,
            'nomor_polisi' => $t['nomor_polisi'] ?? null,
            'jenis' => $t['jenis'] ?? null
        ];
    }, $tps)) ?>;

    // Format angka dengan titik (1.000)
    function formatAngka(input) {
        var value = input.value.replace(/[^0-9]/g, '');
        if (value === '') {
            input.value = '';
            return;
        }
        var formatted = parseInt(value).toLocaleString('id-ID');
        input.value = formatted;
    }

    // Ambil nilai angka dari input (hapus titik)
    function getAngka(input) {
        var value = input.value.replace(/\./g, '');
        return parseFloat(value) || 0;
    }

    // Format tampilan angka
    function tampilAngka(angka) {
        return angka.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 2});
    }

    // Cari TPS berdasarkan barcode
    function cariTps() {
        var kode = document.getElementById('barcodeInput').value.trim();
        if (!kode) return;
        
        var found = tpsData.find(function(t) { return t.kode === kode; });
        
        var hasilScan = document.getElementById('hasilScan');
        var hasilError = document.getElementById('hiddenError');
        var infoTps = document.getElementById('infoTps');
        
        if (found) {
            hasilScan.classList.remove('d-none');
            hasilError.classList.add('d-none');
            
            infoTps.innerHTML = '<strong>' + found.nama_tps + '</strong><br>' +
                'Kec: ' + found.kecamatan + '<br>' +
                'Sopir: ' + (found.nama_sopir || '<span class="text-danger">Belum ada</span>') + '<br>' +
                'Truck: ' + (found.nomor_polisi || '<span class="text-danger">Belum ada</span>') + ' (' + (found.jenis || '-') + ')';
            
            // ISI OTOMATIS - ID TPS, SOPIR, TRUCK
            document.getElementById('id_tps').value = found.id;
            document.getElementById('id_sopir').value = found.id_sopir || '';
            document.getElementById('id_truck').value = found.id_truck || '';
            
            // Tampilkan di panel info
            document.getElementById('displayTps').textContent = found.nama_tps + ' (' + found.kode + ')';
            document.getElementById('displaySopir').textContent = found.nama_sopir || '-';
            document.getElementById('displayTruck').textContent = found.nomor_polisi ? found.nomor_polisi + ' (' + found.jenis + ')' : '-';
            
            document.getElementById('berat1').focus();
        } else {
            hasilScan.classList.add('d-none');
            hasilError.classList.remove('d-none');
            document.getElementById('msgError').textContent = 'Kode "' + kode + '" tidak ditemukan!';
            
            document.getElementById('id_tps').value = '';
            document.getElementById('id_sopir').value = '';
            document.getElementById('id_truck').value = '';
        }
    }

    // Hitung Netto dan Total
    function hitung() {
        var b1 = getAngka(document.getElementById('berat1'));
        var b2 = getAngka(document.getElementById('berat2'));
        var harga = getAngka(document.getElementById('harga'));
        
        var netto = b1 - b2;
        
        // Tampilkan format (dengan titik)
        document.getElementById('berat_netto').value = tampilAngka(netto > 0 ? netto : 0);
        document.getElementById('total').value = tampilAngka(Math.floor(netto * harga));
        
        // Simpan nilai asli ke hidden fields (tanpa titik)
        document.getElementById('berat1_db').value = b1;
        document.getElementById('berat2_db').value = b2;
        document.getElementById('berat_netto_db').value = netto > 0 ? netto : 0;
        document.getElementById('harga_db').value = harga;
        document.getElementById('total_db').value = Math.floor(netto * harga);
    }

    // Enter key untuk scan
    document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            cariTps();
        }
    });
</script>
</body>
</html>
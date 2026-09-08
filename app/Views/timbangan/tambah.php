<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-plus"></i> Tambah Timbangan</h4>
    <a href="<?= base_url('timbangan') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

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
        <!-- Start -->
        <div class="card mt-3">
    <div class="card-header bg-warning">
        <h5 class="mb-0">
            <i class="fas fa-weight-hanging"></i> Berat Timbangan
        </h5>
    </div>

    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <tr>
                <th>Berat (Kg) :</th>

                <td>
                    <span id="displayBerat">-</span>
                </td>
            </tr>

            <tr>
                <th>Status :</th>

                <td>
                    <span
                        id="statusTimbangan"
                        class="text-muted"
                    >
                        Menghubungkan...
                    </span>
                </td>
            </tr>

            <tr>
                <td colspan="2" class="text-center">

                    <button
                        type="button"
                        id="btnAmbilBerat"
                        class="btn btn-success btn-sm"
                        onclick="ambilBerat()"
                    >
                        <i class="fas fa-download"></i>
                        Ambil Berat
                    </button>

                </td>
            </tr>
        </table>
    </div>
</div>
         <!-- End -->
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
                                <input type="date" name="tanggal_timbang2" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Jam Timbang 2</label>
                                <input type="time" name="jam_timbang2" class="form-control" value="<?= date('H:i') ?>" required>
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
                                <input type="text" id="harga" class="form-control text-end" placeholder="0" oninput="formatAngka(this); hitung()">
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

    // Data Truck (untuk ambil kapasitas sebagai default berat 2)
    var trucksData = <?= json_encode(array_map(function($t) {
        return [
            'id' => $t['id'],
            'nomor_polisi' => $t['nomor_polisi'] ?? '',
            'kapasitas' => $t['kapasitas'] ?? 0
        ];
    }, $trucks)) ?>;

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

            // Isi default Berat 2 dari kapasitas truck yang terkait
            if (found.id_truck) {
                var truck = trucksData.find(function(t) { return t.id == found.id_truck; });
                if (truck && truck.kapasitas) {
                    document.getElementById('berat2').value = parseInt(truck.kapasitas).toLocaleString('id-ID');
                } else {
                    document.getElementById('berat2').value = '';
                }
            } else {
                document.getElementById('berat2').value = '';
            }
            
            // Tampilkan di panel info
            document.getElementById('displayTps').textContent = found.nama_tps + ' (' + found.kode + ')';
            document.getElementById('displaySopir').textContent = found.nama_sopir || '-';
            document.getElementById('displayTruck').textContent = found.nomor_polisi ? found.nomor_polisi + ' (' + found.jenis + ')' : '-';
            // program lama menambah berat
            document.getElementById('berat1').focus();
            //program baru
            //document.getElementById('btnAmbilBerat').focus();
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

    // start new Hitung Berat

    // =========================================================
// TIMBANGAN REALTIME
// =========================================================

let beratRealtime = null;


// =========================================================
// MEMBACA BERAT DARI PYTHON
// =========================================================

function bacaBeratTimbangan() {

    fetch('http://127.0.0.1:5050/api/berat')

        .then(function(response) {

            if (!response.ok) {
                throw new Error(
                    'Python Service tidak merespons'
                );
            }

            return response.json();
        })

        .then(function(data) {

            var displayBerat =
                document.getElementById(
                    'displayBerat'
                );

            var statusTimbangan =
                document.getElementById(
                    'statusTimbangan'
                );


            if (
                data.connected === true &&
                data.berat !== null
            ) {

                beratRealtime =
                    parseFloat(data.berat);


                displayBerat.textContent =
                    tampilAngka(
                        beratRealtime
                    ) + ' Kg';


                statusTimbangan.textContent =
                    '● Timbangan terhubung';

                statusTimbangan.className =
                    'small mt-2 text-success';

            } else {

                beratRealtime = null;

                displayBerat.textContent =
                    '---';

                statusTimbangan.textContent =
                    '● Timbangan tidak terhubung';

                statusTimbangan.className =
                    'small mt-2 text-danger';
            }

        })

        .catch(function(error) {

            console.error(
                'Timbangan:',
                error
            );

            beratRealtime = null;

            document.getElementById(
                'displayBerat'
            ).textContent = '---';

            document.getElementById(
                'statusTimbangan'
            ).textContent =
                '● Service timbangan tidak aktif';

            document.getElementById(
                'statusTimbangan'
            ).className =
                'small mt-2 text-danger';

        });
}


// =========================================================
// AMBIL BERAT REALTIME → BERAT 1
// =========================================================

function ambilBerat() {

    if (
        beratRealtime === null ||
        isNaN(beratRealtime)
    ) {

        alert(
            'Berat timbangan belum tersedia.'
        );

        return;
    }


    if (beratRealtime <= 0) {

        alert(
            'Berat timbangan masih 0 Kg.'
        );

        return;
    }


    // Masukkan berat ke input Berat 1
    document.getElementById(
        'berat1'
    ).value =
        tampilAngka(
            beratRealtime
        );


    // Hitung ulang Netto dan Total
    hitung();


    // Fokus ke harga
    document.getElementById(
        'harga'
    ).focus();
}


// =========================================================
// UPDATE BERAT REALTIME SETIAP 500 ms
// =========================================================

setInterval(
    bacaBeratTimbangan,
    500
);


// Jalankan pertama kali
bacaBeratTimbangan();

    // end hitung berat

    // Enter key untuk scan
    document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            cariTps();
        }
    });
</script>
<?= $this->endSection() ?>
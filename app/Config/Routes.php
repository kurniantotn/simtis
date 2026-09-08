<?php

// Routing Login
$routes->get('/', static function () {
    return redirect()->to('/login');
});
$routes->get('/login', 'Login::index');
$routes->post('/login/process', 'Login::process');
$routes->get('/logout', 'Login::logout');

// Tambah route ini
$routes->get('/register', 'Register::index');
$routes->post('/register/process', 'Register::process');

// Routing Dashboard
$routes->get('/dashboard', 'Dashboard::index');

// =====================================================
// ROUTE USER
// =====================================================
$routes->get('/user', 'User::index');
$routes->get('/user/tambah', 'User::tambah');
$routes->post('/user/proses', 'User::proses');
$routes->get('/user/edit/(:num)', 'User::edit/$1');
$routes->post('/user/prosesEdit/(:num)', 'User::prosesEdit/$1');
$routes->get('/user/hapus/(:num)', 'User::hapus/$1');

// =====================================================
// ROUTE ROLE (PENGATURAN ROLE)
// =====================================================
$routes->get('/role', 'Role::index');
$routes->get('/role/tambah', 'Role::tambah');
$routes->post('/role/proses', 'Role::proses');
$routes->get('/role/edit/(:num)', 'Role::edit/$1');
$routes->post('/role/prosesEdit/(:num)', 'Role::prosesEdit/$1');
$routes->get('/role/hapus/(:num)', 'Role::hapus/$1');
// =====================================================
// ROUTE TRUK (DATA TRUK)
// =====================================================
$routes->get('/truck', 'Truk::index');
$routes->get('/truck/tambah', 'Truk::tambah');
$routes->post('/truck/proses', 'Truk::proses');
$routes->get('/truck/edit/(:num)', 'Truk::edit/$1');
$routes->post('/truck/prosesEdit/(:num)', 'Truk::prosesEdit/$1');
$routes->get('/truck/hapus/(:num)', 'Truk::hapus/$1');
// =====================================================
// ROUTE SOPIR (DATA SOPIR)
// =====================================================
$routes->get('/sopir', 'Sopir::index');
$routes->get('/sopir/tambah', 'Sopir::tambah');
$routes->post('/sopir/proses', 'Sopir::proses');
$routes->get('/sopir/edit/(:num)', 'Sopir::edit/$1');
$routes->post('/sopir/prosesEdit/(:num)', 'Sopir::prosesEdit/$1');
$routes->get('/sopir/hapus/(:num)', 'Sopir::hapus/$1');
// =====================================================
// ROUTE TPS
// =====================================================
$routes->get('/tps', 'Tps::index');
$routes->get('/tps/tambah', 'Tps::tambah');
$routes->post('/tps/proses', 'Tps::proses');
$routes->get('/tps/edit/(:num)', 'Tps::edit/$1');
$routes->post('/tps/prosesEdit/(:num)', 'Tps::prosesEdit/$1');
$routes->get('/tps/hapus/(:num)', 'Tps::hapus/$1');
// =====================================================
// ROUTE KECAMATAN
// =====================================================
$routes->get('/kecamatan', 'Kecamatan::index');
$routes->get('/kecamatan/tambah', 'Kecamatan::tambah');
$routes->post('/kecamatan/proses', 'Kecamatan::proses');
$routes->get('/kecamatan/edit/(:num)', 'Kecamatan::edit/$1');
$routes->post('/kecamatan/prosesEdit/(:num)', 'Kecamatan::prosesEdit/$1');
$routes->get('/kecamatan/hapus/(:num)', 'Kecamatan::hapus/$1');
// =====================================================
// ROUTE JENIS TRUK
// =====================================================
$routes->get('jenis-truk', 'JenisTruk::index');
$routes->get('jenis-truk/tambah', 'JenisTruk::tambah');
$routes->post('jenis-truk/proses', 'JenisTruk::proses');
$routes->get('jenis-truk/edit/(:num)', 'JenisTruk::edit/$1');
$routes->post('jenis-truk/prosesEdit/(:num)', 'JenisTruk::prosesEdit/$1');
$routes->get('jenis-truk/hapus/(:num)', 'JenisTruk::hapus/$1');
// =====================================================
// ROUTE TIMBANGAN
// =====================================================
// app/Config/Routes.php
$routes->get('timbangan', 'Timbangan::index');
$routes->get('timbangan/tambah', 'Timbangan::tambah');
$routes->get('timbangan/edit/(:num)', 'Timbangan::edit/$1');
$routes->post('timbangan/update/(:num)', 'Timbangan::update/$1');
$routes->post('timbangan/proses', 'Timbangan::proses');
$routes->get('timbangan/hapus/(:num)', 'Timbangan::hapus/$1');
$routes->get('timbangan/struk/(:num)', 'Timbangan::struk/$1');

$routes->post('tps/generate-kode', 'Tps::generateKode');

// app/Config/Routes.php
$routes->post('tps/cari-kode', 'Tps::cariKode');

// Laporan
/*$routes->get('laporan', 'Laporan::index');
$routes->get('laporan/harian', 'Laporan::harian');
$routes->get('laporan/bulanan', 'Laporan::bulanan');
$routes->get('laporan/tahunan', 'Laporan::tahunan');

// Export CSV
$routes->get('laporan/csvHarian', 'Laporan::csvHarian');
$routes->get('laporan/csvBulanan', 'Laporan::csvBulanan');
$routes->get('laporan/csvTahunan', 'Laporan::csvTahunan');

// Export PDF
$routes->get('laporan/pdfHarian', 'Laporan::pdfHarian');
$routes->get('laporan/pdfBulanan', 'Laporan::pdfBulanan');
$routes->get('laporan/pdfTahunan', 'Laporan::pdfTahunan');*/

$routes->get('laporan', 'Laporan::index');
$routes->get('laporan/excel', 'Laporan::excel');
$routes->get('laporan/pdf', 'Laporan::pdf');
//laporan volume
$routes->get('laporan/volume', 'Laporan::volume');
$routes->get('laporan/volume/excel', 'Laporan::volumeExcel');
$routes->get('laporan/volume/pdf', 'Laporan::volumePdf');
//laporan pendapatan
$routes->get('laporan/pendapatan', 'Laporan::pendapatan');
$routes->get('laporan/pendapatan/excel', 'Laporan::pendapatanExcel');
$routes->get('laporan/pendapatan/pdf', 'Laporan::pendapatanPdf');
//laporan transaksi
$routes->get('laporan/transaksi', 'Laporan::transaksi');
$routes->get('laporan/transaksi/excel', 'Laporan::transaksiExcel');
$routes->get('laporan/transaksi/pdf', 'Laporan::transaksiPdf');

//BACKUP dan RESTORE
$routes->group('backup', ['filter' => 'admin'], function ($routes) {
    $routes->get('', 'Backup::index');
    $routes->get('unduh', 'Backup::backup');
    $routes->post('simpan', 'Backup::backupSimpan');
    $routes->get('download/(:any)', 'Backup::download/$1');
    $routes->get('hapus/(:any)', 'Backup::hapusBackup/$1');
    $routes->post('restore', 'Backup::restore');
    $routes->post('restore-server/(:any)', 'Backup::restoreDariServer/$1');
});
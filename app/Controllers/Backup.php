<?php

namespace App\Controllers;

use Config\Database;

class Backup extends BaseController
{
    // Tabel yang tidak perlu di-backup (opsional, sesuaikan kebutuhan)
    protected $excludedTables = ['migrations'];

    public function __construct()
    {
         // Proteksi login & role sudah ditangani oleh AdminFilter di routes  
    }

    public function index()
    {
        $backupDir = WRITEPATH . 'backup/';
        $files = [];

        if (is_dir($backupDir)) {
            $items = array_diff(scandir($backupDir), ['.', '..']);
            foreach ($items as $item) {
                if (pathinfo($item, PATHINFO_EXTENSION) === 'sql') {
                    $files[] = [
                        'nama'    => $item,
                        'ukuran'  => round(filesize($backupDir . $item) / 1024, 1) . ' KB',
                        'tanggal' => date('d-m-Y H:i', filemtime($backupDir . $item)),
                    ];
                }
            }
            usort($files, fn($a, $b) => strcmp($b['nama'], $a['nama']));
        }

        $data = [
            'active' => 'backup',
            'title'  => 'Backup & Restore Data - SIMTIS',
            'files'  => $files,
        ];

        return view('backup/index', $data);
    }

    // Generate & langsung download backup (tidak disimpan di server)
    public function backup()
    {
        $sql = $this->generateBackupSql();
        $filename = 'backup_simtis_' . date('Ymd_His') . '.sql';

        return $this->response
            ->setContentType('application/sql')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($sql);
    }

    // Generate & simpan backup ke server (folder writable/backup)
    public function backupSimpan()
    {
        $sql = $this->generateBackupSql();

        $backupDir = WRITEPATH . 'backup/';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup_simtis_' . date('Ymd_His') . '.sql';
        file_put_contents($backupDir . $filename, $sql);

        return redirect()->to('/backup')->with('success', 'Backup berhasil disimpan: ' . $filename);
    }

    // Download backup yang tersimpan di server
    public function download($filename)
    {
        $path = WRITEPATH . 'backup/' . basename($filename);

        if (!file_exists($path)) {
            return redirect()->to('/backup')->with('error', 'File backup tidak ditemukan!');
        }

        return $this->response->download($path, null);
    }

    // Hapus file backup di server
    public function hapusBackup($filename)
    {
        $path = WRITEPATH . 'backup/' . basename($filename);

        if (file_exists($path)) {
            unlink($path);
            return redirect()->to('/backup')->with('success', 'File backup berhasil dihapus!');
        }

        return redirect()->to('/backup')->with('error', 'File backup tidak ditemukan!');
    }

    // Restore dari file upload
    public function restore()
    {
        $file = $this->request->getFile('file_backup');

        if (!$file || !$file->isValid()) {
            return redirect()->to('/backup')->with('error', 'File backup tidak valid atau gagal diupload!');
        }

        if (strtolower($file->getClientExtension()) !== 'sql') {
            return redirect()->to('/backup')->with('error', 'File harus berformat .sql!');
        }

        if (!$this->request->getPost('konfirmasi')) {
            return redirect()->to('/backup')->with('error', 'Anda harus mencentang konfirmasi sebelum restore!');
        }

        $sqlContent = file_get_contents($file->getTempName());

        try {
            $this->jalankanRestore($sqlContent);
        } catch (\Throwable $e) {
            return redirect()->to('/backup')->with('error', 'Restore gagal: ' . $e->getMessage());
        }

        return redirect()->to('/backup')->with('success', 'Restore data berhasil dijalankan!');
    }

    // Restore dari file backup yang sudah tersimpan di server
    public function restoreDariServer($filename)
    {
        if (!$this->request->getPost('konfirmasi')) {
            return redirect()->to('/backup')->with('error', 'Anda harus mencentang konfirmasi sebelum restore!');
        }

        $path = WRITEPATH . 'backup/' . basename($filename);

        if (!file_exists($path)) {
            return redirect()->to('/backup')->with('error', 'File backup tidak ditemukan!');
        }

        $sqlContent = file_get_contents($path);

        try {
            $this->jalankanRestore($sqlContent);
        } catch (\Throwable $e) {
            return redirect()->to('/backup')->with('error', 'Restore gagal: ' . $e->getMessage());
        }

        return redirect()->to('/backup')->with('success', 'Restore data dari "' . $filename . '" berhasil!');
    }

    // ============ HELPER ============

    private function generateBackupSql()
    {
        $db = Database::connect();
        $tables = $db->listTables();

        $sql = "-- Backup SIMTIS\n";
        $sql .= "-- Tanggal  : " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database : " . $db->getDatabase() . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            if (in_array($table, $this->excludedTables)) {
                continue;
            }

            // Struktur tabel
            $createResult = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createStatement = $createResult['Create Table'] ?? '';

            $sql .= "-- --------------------------------------------------------\n";
            $sql .= "-- Struktur tabel `{$table}`\n";
            $sql .= "-- --------------------------------------------------------\n\n";
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createStatement . ";\n\n";

            // Data tabel
            $rows = $db->query("SELECT * FROM `{$table}`")->getResultArray();

            if (!empty($rows)) {
                $columns = array_keys($rows[0]);
                $columnList = '`' . implode('`, `', $columns) . '`';

                $sql .= "-- Data tabel `{$table}`\n";

                foreach (array_chunk($rows, 200) as $chunk) {
                    $sql .= "INSERT INTO `{$table}` ({$columnList}) VALUES\n";
                    $valueLines = [];

                    foreach ($chunk as $row) {
                        $values = array_map(function ($v) use ($db) {
                            return $v === null ? 'NULL' : $db->escape($v);
                        }, array_values($row));

                        $valueLines[] = '(' . implode(', ', $values) . ')';
                    }

                    $sql .= implode(",\n", $valueLines) . ";\n\n";
                }
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $sql;
    }

    private function jalankanRestore($sqlContent)
    {
        $db = Database::connect();
        $queries = $this->pecahSqlStatements($sqlContent);

        $db->transStart();

        foreach ($queries as $query) {
            $query = trim($query);
            if ($query === '' || strpos($query, '--') === 0) {
                continue;
            }
            $db->query($query);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception('Transaksi restore gagal, database dikembalikan ke kondisi semula.');
        }
    }

    private function pecahSqlStatements($sql)
    {
        // Hapus baris komentar
        $sql = preg_replace('/^--.*$/m', '', $sql);

        // Pecah per statement (asumsi tidak ada stored procedure/trigger)
        $statements = preg_split('/;\s*[\r\n]+/', $sql);

        return array_filter(array_map('trim', $statements));
    }
}
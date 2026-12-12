<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

$sekolah = new Sekolah('SMK Negeri 1 Palangka Raya');
$sekolah->tambahPegawai(new Guru('G-001', 'Budi Santoso', 3500000, 'Pemrograman', 900000));
$sekolah->tambahPegawai(new Staf('S-001', 'Siti Aminah', 2800000, 'Keuangan', 650000));
$sekolah->tambahPegawai(new Honorer('H-001', 'Rezy Amda Pratama', 35000, 80));

echo "=== {$sekolah->namaSekolah} ===\n";
foreach ($sekolah->getDaftarPegawai() as $pegawai) {
    echo $pegawai->info() . "\n";
}

echo "Total Gaji Semua Pegawai: Rp "
    . number_format($sekolah->hitungTotalGaji(), 0, ',', '.') . "\n";
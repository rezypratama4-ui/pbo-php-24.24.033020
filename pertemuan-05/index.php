<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';
require_once __DIR__ . '/Staf.php';

$sekolah = new Sekolah();
$sekolah->tambahPegawai(new Guru('Rezy Amda Pratama', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Nadia Putri', 3500000, 500000));
$sekolah->tambahPegawai(new Honorer('Rizky Pratama', 25000, 80));

foreach ($sekolah->totalGaji() ? [1] : [] as $_) {
    echo "Total Gaji: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";
}

/*
 * Catatan error saat mencoba meng-override method final info():
 *
 * class GuruOverride extends Pegawai
 * {
 *     public function info(): string
 *     {
 *         return 'Override';
 *     }
 * }
 *
 * Fatal error: Cannot override final method Pegawai::info()
 */
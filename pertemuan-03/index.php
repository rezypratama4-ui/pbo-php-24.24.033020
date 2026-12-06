<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

$a = new Rekening('001', 'Andi');
$b = new Rekening('002', 'Rezy Amda Pratama');

$a->setor(100000);
echo "Saldo awal setor A: " . $a->getSaldo() . "\n";

$a->transfer($b, 40000);
echo "Saldo Rekening 001: " . $a->getSaldo() . "\n";
echo "Saldo Rekening 002: " . $b->getSaldo() . "\n";

echo "\nRiwayat Rekening 001:\n";
foreach ($a->getRiwayat() as $item) {
    echo "- {$item}\n";
}

$siswa = new Siswa('Rezy Amda Pratama', 90);
$siswa->setNilai(150); // Di luar 0-100 -> ditolak, nilai tetap 90
echo "\nNilai Siswa: " . $siswa->getNilai() . "\n";

/*
 * CONTOH 1 AKSES ILEGAL YANG DITOLAK PHP (Visibility error):
 * Mengakses properti private $saldo secara langsung dari luar class Rekening:
 * $a->saldo = 999999;
 * Fatal error: Uncaught Error: Cannot access private property Rekening::$saldo
 */

/*
 * CONTOH 2 AKSES ILEGAL YANG DITOLAK PHP (TypeError pada strict_types=1):
 * Mengirimkan tipe data string ke setNilai(int) atau transfer(Rekening, float):
 * $siswa->setNilai('sembilan puluh');
 * Fatal error: Uncaught TypeError: Siswa::setNilai(): Argument #1 ($nilai) must be of type int, string given
 */

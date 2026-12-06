<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Produk.php';
require_once __DIR__ . '/Semester.php';

$mhs1 = new Mahasiswa('24.24.033020', 'Rezy Amda Pratama', 'Pendidikan Teknologi Informasi', 3.75, Semester::Ganjil);
$mhs2 = new Mahasiswa('24.24.033021', 'Nadia Putri', 'Pendidikan Teknologi Informasi', 3.25, Semester::Genap);
$mhs3 = new Mahasiswa('24.24.033022', 'Rizky Pratama', 'Pendidikan Teknologi Informasi', 2.85, Semester::Ganjil);

echo "=== DATA MAHASISWA (Batas SKS: " . Mahasiswa::BATAS_SKS . ") ===\n";
foreach ([$mhs1, $mhs2, $mhs3] as $mhs) {
    echo $mhs->info() . ' | Predikat: ' . $mhs->predikat() . "\n";
}
echo 'Jumlah objek Mahasiswa: ' . Mahasiswa::getJumlah() . "\n";

$prd1 = new Produk('Keyboard Mechanical', 350000, 8);
$prd2 = new Produk('Mouse Wireless', 145000, 15);
$prd3 = new Produk('USB Hub 4-Port', 95000, 12);

echo "\n=== DATA PRODUK ===\n";
foreach ([$prd1, $prd2, $prd3] as $prd) {
    echo $prd->info() . "\n";
}
echo 'Jumlah objek Produk: ' . Produk::getJumlah() . "\n";

/*
 * Bukti error saat mengubah readonly property $nim:
 *
 * try {
 *     $mhs1->nim = '24.24.099999';
 * } catch (Error $e) {
 *     echo "Error readonly nim: " . $e->getMessage() . "\n";
 *     // Error: Cannot modify readonly property Mahasiswa::$nim
 * }
 */

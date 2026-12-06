<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('24.24.033020', 'Rezy Amda Pratama', 'Pendidikan Teknologi Informasi', 3.75),
    new Mahasiswa('24.24.033021', 'Nadia Putri', 'Pendidikan Teknologi Informasi', 3.25),
    new Mahasiswa('24.24.033022', 'Rizky Pratama', 'Pendidikan Teknologi Informasi', 2.85),
];

echo "=== DATA MAHASISWA ===\n";
foreach ($mahasiswaList as $mahasiswa) {
    echo $mahasiswa->info() . ' | Predikat: ' . $mahasiswa->predikat() . "\n";
}

$produkList = [
    new Produk('Keyboard Mechanical', 350000, 8),
    new Produk('Mouse Wireless', 145000, 15),
    new Produk('USB Hub 4-Port', 95000, 12),
];

echo "\n=== DATA PRODUK ===\n";
foreach ($produkList as $produk) {
    echo $produk->info() . "\n";
}

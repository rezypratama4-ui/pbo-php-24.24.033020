<?php

declare(strict_types=1);

require_once __DIR__ . '/Email.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/SMS.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/WhatsApp.php';
require_once __DIR__ . '/kirimSemua.php';

/** @var array<int, BangunDatar> $daftarBangun */
$daftarBangun = [
    new Segitiga(alas: 6.0, tinggi: 4.0, sisiA: 6.0, sisiB: 5.0, sisiC: 5.0),
    new PersegiPanjang(panjang: 10.0, lebar: 5.0),
];

echo "=== BANGUN DATAR ===\n";
foreach ($daftarBangun as $bangun) {
    echo $bangun->ringkasan() . "\n";
}

/** @var array<int, Notifikasi> $saluran */
$saluran = [
    new Email('rezy.pratama@example.com', 'Notifikasi Lab PBO'),
    new WhatsApp('+6281234567890'),
    new SMS('+6281234567890'),
];

echo "\n=== NOTIFIKASI POLIMORFIS ===\n";
kirimSemua($saluran, 'Tugas Pertemuan 6 siap diperiksa.');
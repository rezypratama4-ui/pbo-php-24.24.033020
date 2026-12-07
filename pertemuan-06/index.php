<?php

declare(strict_types=1);

require_once __DIR__ . '/Email.php';
require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/SMS.php';
require_once __DIR__ . '/WhatsApp.php';
require_once __DIR__ . '/kirimSemua.php';

$daftarBangun = [
    new Lingkaran(7.0),
    new Persegi(5.0),
    new PersegiPanjang(3.0, 4.0),
];

echo "=== BANGUN DATAR ===\n";
foreach ($daftarBangun as $bangun) {
    echo get_class($bangun)
        . ' | Luas: ' . round($bangun->luas(), 2)
        . ' | Keliling: ' . round($bangun->keliling(), 2) . "\n";
}

echo "\n=== NOTIFIKASI POLIMORFIS ===\n";
$hasilKirim = kirimSemua(
    [new Email(), new WhatsApp(), new SMS()],
    'Notifikasi Lab 6 terkirim'
);

foreach ($hasilKirim as $baris) {
    echo $baris . "\n";
}
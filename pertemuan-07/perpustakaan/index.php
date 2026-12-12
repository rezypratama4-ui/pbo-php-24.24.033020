<?php

require __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku = new Buku('Pemrograman Berorientasi Objek PHP');
$anggota = new Anggota('Rezy Amda Pratama');
$pinjam = new Peminjaman($anggota, $buku);
$pinjam->kembalikan();

echo "Buku: {$buku->judul} | createdAt: " . ($buku->getCreatedAt() ?? '-') . "\n";
echo "Anggota: {$anggota->nama} | createdAt: " . ($anggota->getCreatedAt() ?? '-') . "\n";
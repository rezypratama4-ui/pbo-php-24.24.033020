<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$anggota = new Anggota('24.24.033020', 'Rezy Amda Pratama');
$buku = new Buku('BK-007', 'Pemrograman Berorientasi Objek PHP', 'Tim Lab PBO');

echo "Anggota: {$anggota->nama} (dibuat: {$anggota->createdAt->format('Y-m-d H:i:s')})\n";
echo "Buku awal: {$buku->judul} | Tersedia: " . ($buku->tersedia ? 'Ya' : 'Tidak') . "\n";

$pinjam = new Peminjaman($anggota, $buku);
echo "Dipinjam pada: {$pinjam->tanggalPinjam->format('Y-m-d H:i:s')} | Tersedia: " . ($buku->tersedia ? 'Ya' : 'Tidak') . "\n";

$pinjam->kembalikan();
echo "Dikembalikan pada: {$pinjam->tanggalKembali?->format('Y-m-d H:i:s')} | Tersedia: " . ($buku->tersedia ? 'Ya' : 'Tidak') . "\n";
echo "Update terakhir buku: {$buku->updatedAt?->format('Y-m-d H:i:s')}\n";
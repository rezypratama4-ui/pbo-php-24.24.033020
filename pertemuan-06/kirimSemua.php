<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

/**
 * @param array<int, mixed> $notifikasi
 * @return array<int, string>
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasi as $item) {
        if (!$item instanceof Notifikasi) {
            throw new InvalidArgumentException('Elemen harus mengimplementasikan Notifikasi.');
        }

        $hasil[] = $item->kirim($pesan);
    }

    return $hasil;
}
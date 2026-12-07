<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

/**
 * Mengirim pesan secara polimorfis ke seluruh objek Notifikasi.
 *
 * @param array<int, mixed> $notifikasi
 */
function kirimSemua(array $notifikasi, string $pesan): void
{
    foreach ($notifikasi as $kanal) {
        if (!$kanal instanceof Notifikasi) {
            throw new InvalidArgumentException(
                'Setiap elemen $notifikasi harus mengimplementasikan interface Notifikasi.'
            );
        }

        $kanal->kirim($pesan);
    }
}
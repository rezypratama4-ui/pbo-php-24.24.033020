<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

class SMS implements Notifikasi
{
    public function __construct(
        public string $nomorTujuan,
    ) {
    }

    public function kirim(string $pesan): void
    {
        echo "[SMS -> {$this->nomorTujuan}]: {$pesan}\n";
    }
}
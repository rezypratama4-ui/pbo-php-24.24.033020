<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

class Email implements Notifikasi
{
    public function __construct(
        public string $tujuan,
        public string $subjek = 'Informasi Sistem',
    ) {
    }

    public function kirim(string $pesan): void
    {
        echo "[Email -> {$this->tujuan}] ({$this->subjek}): {$pesan}\n";
    }
}
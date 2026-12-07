<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

class SMS implements Notifikasi
{
    public function __construct(
        public string $nomor = '+6281234567890',
    ) {
    }

    public function kirim(string $pesan): string
    {
        return "SMS ke {$this->nomor}: {$pesan}";
    }
}
<?php

declare(strict_types=1);

require_once __DIR__ . '/Notifikasi.php';

class WhatsApp implements Notifikasi
{
    public function __construct(
        public string $nomorTujuan,
    ) {
    }

    public function kirim(string $pesan): void
    {
        echo "[WhatsApp -> {$this->nomorTujuan}]: {$pesan}\n";
    }
}
<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;
use DateTimeImmutable;
use RuntimeException;

class Peminjaman
{
    public DateTimeImmutable $tanggalPinjam;
    public ?DateTimeImmutable $tanggalKembali = null;

    public function __construct(
        public Anggota $anggota,
        public Buku $buku,
    ) {
        if (!$this->buku->tersedia) {
            throw new RuntimeException("Buku '{$this->buku->judul}' sedang tidak tersedia.");
        }

        $this->buku->tersedia = false;
        $this->buku->touch();
        $this->tanggalPinjam = new DateTimeImmutable();
    }

    public function kembalikan(): void
    {
        $this->buku->tersedia = true;
        $this->buku->touch();
        $this->tanggalKembali = new DateTimeImmutable();
    }
}
<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;
use RuntimeException;

class Peminjaman
{
    public bool $dipinjam = false;
    public ?string $tanggalPinjam = null;
    public ?string $tanggalKembali = null;

    public function __construct(
        public Anggota $anggota,
        public Buku $buku,
    ) {
        if ($this->dipinjam) {
            throw new RuntimeException("Buku '{$this->buku->judul}' sedang dipinjam.");
        }

        $this->dipinjam = true;
        $this->buku->touch();
        $this->tanggalPinjam = (string) date('Y-m-d H:i:s');
    }

    public function kembalikan(): void
    {
        $this->dipinjam = false;
        $this->buku->touch();
        $this->tanggalKembali = (string) date('Y-m-d H:i:s');
    }
}
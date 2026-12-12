<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

class Buku
{
    use Timestampable;

    public function __construct(
        public string $kode,
        public string $judul,
        public string $penulis,
        public bool $tersedia = true,
    ) {
        $this->initTimestamps();
    }

    public function ubahJudul(string $judulBaru): void
    {
        $this->judul = $judulBaru;
        $this->touch();
    }
}
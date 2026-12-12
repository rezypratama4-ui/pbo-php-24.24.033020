<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

class Anggota
{
    use Timestampable;

    public function __construct(
        public string $nimOrId,
        public string $nama,
    ) {
        $this->initTimestamps();
    }

    public function gantiNama(string $namaBaru): void
    {
        $this->nama = $namaBaru;
        $this->touch();
    }
}
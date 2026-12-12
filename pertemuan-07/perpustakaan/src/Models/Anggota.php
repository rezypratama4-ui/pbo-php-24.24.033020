<?php

namespace App\Models;

use App\Traits\Timestampable;

class Anggota
{
    use Timestampable;

    public string $nama;

    public function __construct(string $nama)
    {
        $this->nama = $nama;
        $this->touch();
    }
}
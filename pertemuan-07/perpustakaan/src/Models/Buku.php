<?php

namespace App\Models;

use App\Traits\Timestampable;

class Buku
{
    use Timestampable;

    public string $judul;

    public function __construct(string $judul)
    {
        $this->judul = $judul;
        $this->touch();
    }
}
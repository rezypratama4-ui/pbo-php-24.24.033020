<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Honorer extends Pegawai
{
    public function __construct(
        string $nip,
        string $nama,
        public float $tarifPerJam,
        public float $jamKerja,
    ) {
        parent::__construct($nip, $nama, 0.0);
    }

    public function hitungGaji(): float
    {
        return $this->tarifPerJam * $this->jamKerja;
    }
}
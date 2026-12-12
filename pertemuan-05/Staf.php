<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Staf extends Pegawai
{
    public function __construct(
        string $nip,
        string $nama,
        float $gajiPokok,
        public string $bagian,
        public float $tunjanganBagian = 500000,
    ) {
        parent::__construct($nip, $nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjanganBagian;
    }
}
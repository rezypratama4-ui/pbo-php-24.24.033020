<?php

declare(strict_types=1);

class Pegawai
{
    public function __construct(
        public string $nama,
        protected float $gajiPokok,
    ) {
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        $gaji = number_format($this->hitungGaji(), 0, ',', '.');

        return "{$this->nama} (" . static::class . ") - Gaji: Rp{$gaji}";
    }
}
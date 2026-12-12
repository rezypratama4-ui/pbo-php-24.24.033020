<?php

declare(strict_types=1);

class Pegawai
{
    public function __construct(
        public string $nip,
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
        return sprintf(
            "[%s] %s | Gaji: Rp %s",
            $this->nip,
            $this->nama,
            number_format($this->hitungGaji(), 0, ',', '.')
        );
    }
}
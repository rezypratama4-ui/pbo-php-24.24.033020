<?php

declare(strict_types=1);

class Produk
{
    private static int $jumlah = 0;

    public function __construct(
        public string $nama,
        public int $harga,
        public int $stok,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        $hargaFormatted = 'Rp' . number_format($this->harga, 0, ',', '.');
        $totalFormatted = 'Rp' . number_format($this->totalNilai(), 0, ',', '.');

        return "{$this->nama} | Harga: {$hargaFormatted} | Stok: {$this->stok} | Total Nilai: {$totalFormatted}";
    }
}

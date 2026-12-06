<?php

declare(strict_types=1);

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;

    /** @var array<int, string> */
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->riwayat[] = "Rekening {$this->nomor} ({$this->pemilik}) dibuka dengan saldo Rp0";
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = 'Setor: +' . number_format($jumlah, 0, ',', '.') . ' | Saldo: ' . number_format($this->saldo, 0, ',', '.');

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = 'Tarik: -' . number_format($jumlah, 0, ',', '.') . ' | Saldo: ' . number_format($this->saldo, 0, ',', '.');

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo || $tujuan === $this) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = 'Transfer ke ' . $tujuan->nomor . ' (' . $tujuan->pemilik . '): -' . number_format($jumlah, 0, ',', '.') . ' | Saldo: ' . number_format($this->saldo, 0, ',', '.');
        $tujuan->riwayat[] = 'Transfer dari ' . $this->nomor . ' (' . $this->pemilik . '): +' . number_format($jumlah, 0, ',', '.') . ' | Saldo: ' . number_format($tujuan->saldo, 0, ',', '.');

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    /** @return array<int, string> */
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}

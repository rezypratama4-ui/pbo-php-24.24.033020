<?php
// LAB 9 — Exception (bagian PHPUnit dikerjakan lokal, kirim tautan repositori)
// Spesifikasi:
//  - NilaiTidakValidException & SaldoTidakCukupException extends Exception
//  - Siswa(): setNilai(int) melempar NilaiTidakValidException jika di luar 0–100
//  - Rekening(float $saldo): tarik(float) melempar SaldoTidakCukupException; getSaldo(): float

class NilaiTidakValidException extends Exception
{
}

class SaldoTidakCukupException extends Exception
{
}

class Siswa
{
    private int $nilai = 0;

    public function __construct(
        public string $nama = '',
        int $nilai = 0,
    ) {
        if ($nilai !== 0) {
            $this->setNilai($nilai);
        }
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException(
                "Nilai harus berada di antara 0 dan 100 (diterima: {$nilai})."
            );
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

class Rekening
{
    public function __construct(
        private float $saldo = 0.0,
    ) {
        if ($this->saldo < 0.0) {
            throw new SaldoTidakCukupException("Saldo awal tidak boleh negatif.");
        }
    }

    public function setor(float $jumlah): void
    {
        if ($jumlah <= 0.0) {
            throw new SaldoTidakCukupException("Jumlah setor harus lebih dari 0.");
        }

        $this->saldo += $jumlah;
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah <= 0.0) {
            throw new SaldoTidakCukupException("Jumlah penarikan harus lebih dari 0.");
        }

        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                sprintf("Saldo tidak cukup (saldo: %.2f, tarik: %.2f).", $this->saldo, $jumlah)
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    try {
        (new Siswa())->setNilai(150);
    } catch (NilaiTidakValidException $e) {
        echo 'Tertangkap: ' . $e->getMessage() . "\n";
    }
}
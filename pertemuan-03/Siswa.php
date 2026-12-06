<?php

declare(strict_types=1);

class Siswa
{
    private string $nama;
    private int $nilai = 0;

    public function __construct(string $nama = '', int $nilai = 0)
    {
        $this->nama = $nama;
        $this->setNilai($nilai);
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            return;
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

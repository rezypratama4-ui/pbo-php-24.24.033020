<?php

declare(strict_types=1);

require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Semester.php';

class Mahasiswa
{
    public const int BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi = 'Pendidikan Teknologi Informasi',
        public float $ipk = 0.0,
        public Semester $semester = Semester::Ganjil,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function predikatEnum(): Predikat
    {
        if ($this->ipk >= 3.51) {
            return Predikat::Cumlaude;
        }

        if ($this->ipk >= 3.00) {
            return Predikat::SangatMemuaskan;
        }

        return Predikat::Memuaskan;
    }

    public function predikat(): string
    {
        return $this->predikatEnum()->label();
    }

    public function info(): string
    {
        $ipkFormatted = number_format($this->ipk, 2);

        return "{$this->nim} - {$this->nama} ({$this->prodi} | {$this->semester->value}) | IPK: {$ipkFormatted}";
    }
}

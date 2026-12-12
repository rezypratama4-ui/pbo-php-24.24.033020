<?php
// LAB 5 — Inheritance & overriding
// Spesifikasi:
//  - Pegawai(string $nama, float $gajiPokok): hitungGaji(): float, FINAL info(): string
//  - Guru(nama, gajiPokok, int $jamMengajar)      -> gajiPokok + jamMengajar x 50.000
//  - Staf(nama, gajiPokok, float $tunjangan)       -> gajiPokok + tunjangan
//  - Honorer(nama, float $gajiPerJam, int $jamKerja) -> gajiPerJam x jamKerja
//  - Sekolah: tambahPegawai(Pegawai $p), totalGaji(): float  (komposisi)

class Pegawai
{
    public function __construct(
        protected string $nama,
        protected float $gajiPokok
    ) {
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        return sprintf(
            "%s - Gaji: Rp %s",
            $this->nama,
            number_format($this->hitungGaji(), 0, ',', '.')
        );
    }
}

class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        protected int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok + ($this->jamMengajar * 50000);
    }
}

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        protected float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok + $this->tunjangan;
    }
}

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPerJam,
        protected int $jamKerja
    ) {
        parent::__construct($nama, 0.0);
        $this->gajiPokok = $gajiPerJam * $this->jamKerja;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }
}

class Sekolah
{
    /** @var Pegawai[] */
    private array $pegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->pegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->pegawai as $p) {
            $total += $p->hitungGaji();
        }
        return $total;
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $guru = new Guru("Rina Wijaya", 4000000, 24);
    $staf = new Staf("Dedi Kurniawan", 3500000, 500000);
    $honorer = new Honorer("Rezy Amda Pratama", 25000, 80);

    $sekolah = new Sekolah();
    $sekolah->tambahPegawai($guru);
    $sekolah->tambahPegawai($staf);
    $sekolah->tambahPegawai($honorer);

    echo $guru->info() . "\n";
    echo $staf->info() . "\n";
    echo $honorer->info() . "\n";
    echo "Total Gaji: Rp " . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";
}
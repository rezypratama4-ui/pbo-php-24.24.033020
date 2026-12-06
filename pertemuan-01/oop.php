<?php

class Buku
{
    public function __construct(
        public string $judul,
        public string $penulis,
        public int $tahun
    ) {}

    public function info(): string
    {
        return "{$this->judul} ({$this->tahun})";
    }
}

$daftarBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
];

foreach ($daftarBuku as $item) {
    echo $item->info() . "\n";
}

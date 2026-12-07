# Pertemuan 6 — Abstraction & Polymorphism

## Kapan Memilih `abstract class`
- Gunakan `abstract class` ketika kelas-kelas turunan memiliki relasi **`is-a`** yang kuat terhadap induknya (misalnya `Lingkaran`, `Persegi`, dan `PersegiPanjang` sama-sama *adalah* `BangunDatar`).
- Cocok ketika kelas induk perlu mendefinisikan method abstrak (`luas(): float`, `keliling(): float`) sekaligus dapat berbagi properti atau method konkret antar-turunan.
- Di PHP, satu kelas hanya dapat mewarisi (`extends`) satu `abstract class`.

## Kapan Memilih `interface`
- Gunakan `interface` ketika fokusnya pada kontrak perilaku (**`can-do`**) lintas kelas yang tidak harus berada dalam satu pohon pewarisan yang sama (misalnya `Email`, `WhatsApp`, dan `SMS` sama-sama bisa `kirim(string $pesan): string` melalui `Notifikasi`).
- Cocok untuk polimorfisme berbasis perilaku pada fungsi seperti `kirimSemua(array $notifikasi, string $pesan): array`.
- Di PHP, sebuah kelas dapat mengimplementasikan banyak `interface` sekaligus.
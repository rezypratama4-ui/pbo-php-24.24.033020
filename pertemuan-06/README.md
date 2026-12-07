# Pertemuan 6 — Abstract Class, Interface, dan Polimorfisme

## Struktur File
- `BangunDatar.php` — `abstract class` dengan method abstrak `luas(): float` dan `keliling(): float`, serta method konkret `ringkasan(): string`.
- `Segitiga.php` — kelas turunan `BangunDatar` yang mengimplementasikan `luas()` dan `keliling()`.
- `PersegiPanjang.php` — kelas turunan `BangunDatar` yang mengimplementasikan `luas()` dan `keliling()`.
- `Notifikasi.php` — `interface` dengan kontrak `kirim(string $pesan): void`.
- `Email.php`, `WhatsApp.php`, `SMS.php` — implementasi konkret `Notifikasi`.
- `kirimSemua.php` — fungsi `kirimSemua(array $notifikasi, string $pesan): void` yang memanggil `kirim()` secara polimorfis.
- `index.php` — contoh eksekusi hierarki `BangunDatar` dan pengiriman notifikasi.

## Kapan Memilih `abstract class` vs `interface`

### Kapan Memilih `abstract class`
Pilih `abstract class` ketika:
1. **Ada hubungan pewarisan erat (`is-a`)**: kelas-kelas turunan memang merupakan jenis spesifik dari konsep induk yang sama (misalnya `Segitiga` dan `PersegiPanjang` sama-sama *adalah* `BangunDatar`).
2. **Perlu berbagi state/properti dan implementasi method bersama**: kelas induk dapat menyimpan properti (`protected`/`private`) serta menyediakan method konkret atau helper bersama (seperti `ringkasan()` pada `BangunDatar`) sambil memaksa subclass mendefinisikan method abstrak (`luas()` dan `keliling()`).
3. **Ingin mengontrol visibilitas dan konstruktor bersama**: kelas abstrak dapat memiliki konstruktor dan properti bervisibilitas `protected` yang diwariskan ke subclass.
4. **Hanya butuh pewarisan tunggal**: di PHP, sebuah kelas hanya dapat `extends` satu kelas induk.

### Kapan Memilih `interface`
Pilih `interface` ketika:
1. **Fokus pada kontrak perilaku (`can-do`) tanpa bergantung pada hierarki kelas**: kelas yang tidak saling terkait secara *is-a* dapat sama-sama memiliki kemampuan tertentu (misalnya `Email`, `WhatsApp`, dan `SMS` sama-sama memenuhi kontrak `Notifikasi` lewat `kirim(string $pesan)`).
2. **Membutuhkan multi-implementasi**: di PHP, sebuah kelas dapat mengimplementasikan banyak `interface` sekaligus (`implements A, B, C`), sedangkan hanya bisa mewarisi satu `abstract class`.
3. **Ingin decoupling dan polimorfisme lintas modul**: pemanggil seperti `kirimSemua(array $notifikasi, string $pesan)` cukup bergantung pada tipe `Notifikasi` (`$kanal instanceof Notifikasi`), tanpa peduli detail internal tiap kanal pengiriman.
4. **Tidak perlu menyimpan state instance di kontrak**: `interface` mendefinisikan perilaku publik (dan konstanta), bukan state/implementasi internal kelas.

### Ringkasan Perbandingan
| Aspek | `abstract class` | `interface` |
| :--- | :--- | :--- |
| Relasi utama | Hubungan `is-a` yang kuat | Kontrak kemampuan (`can-do`) |
| Jumlah di PHP | Maksimal 1 (`extends`) | Bisa banyak (`implements`) |
| Properti & method konkret | Bisa memiliki properti & method konkret | Hanya deklarasi method publik & konstanta |
| Contoh pada Pertemuan 6 | `BangunDatar` (`Segitiga`, `PersegiPanjang`) | `Notifikasi` (`Email`, `WhatsApp`, `SMS`) |
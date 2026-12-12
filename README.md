# Repository PBO PHP - Rabiatul Adawiyah (24.24.032999)

## 3 Perbedaan Gaya Prosedural dan OOP yang Dirasakan
1. **Pengorganisasian Data & Perilaku**: Pada gaya prosedural, data disimpan dalam array asosiatif dan logika pemrosesan berada terpisah di dalam loop/fungsi, sedangkan pada OOP data (properti) dan perilaku (method) disatukan dalam class `Buku`.
2. **Keamanan & Konsistensi Tipe Data**: Pada OOP, tipe parameter dan properti lebih terjaga melalui deklarasi tipe (`string`, `int`) dan encapsulation, sedangkan array prosedural rawan salah ketik kunci array (`'judul'`, `'penulis'`, `'tahun'`).
3. **Kemudahan Perawatan & Pengembangan**: Menambah fitur baru untuk objek buku (misalnya format tampilan atau validasi tahun terbit) lebih rapi dan terpusat di dalam class dibanding mengubah banyak blok prosedural.

<?php

declare(strict_types=1);

require_once __DIR__ . '/Buku.php';

// 2) Versi OOP: buat 3 object Buku lalu tampilkan info()-nya
$daftarBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
];

foreach ($daftarBuku as $buku) {
    echo $buku->info() . "\n";
}

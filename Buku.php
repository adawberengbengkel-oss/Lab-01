<?php

declare(strict_types=1);

class Buku
{
    public function __construct(
        private string $judul,
        private string $penulis,
        private int $tahun
    ) {
    }

    public function info(): string
    {
        return "{$this->judul} - {$this->penulis} ({$this->tahun})";
    }
}

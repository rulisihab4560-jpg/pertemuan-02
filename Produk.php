<?php

declare(strict_types=1);

class Produk
{
    public function __construct(
        private string $nama,
        private int $harga,
        private int $stok
    ) {
    }

    public function info(): string
    {
        $hargaFormatted = number_format($this->harga, 0, ',', '.');
        $totalFormatted = number_format($this->totalNilai(), 0, ',', '.');

        return "{$this->nama} | Harga: Rp{$hargaFormatted} | Stok: {$this->stok} | Total Nilai: Rp{$totalFormatted}";
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}

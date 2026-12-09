<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('24.24.032834', 'Ruli Sihab', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('24.24.032101', 'Aulia Pratama', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('24.24.032102', 'Nadia Rahmah', 'Pendidikan Teknologi Informasi', 2.90),
];

echo "=== DATA MAHASISWA ===\n";
foreach ($mahasiswaList as $mahasiswa) {
    echo $mahasiswa->info() . " | Predikat: " . $mahasiswa->predikat() . "\n";
}

$produkList = [
    new Produk('Keyboard Mechanical', 350000, 12),
    new Produk('Mouse Wireless', 125000, 20),
    new Produk('Monitor 24 Inch', 1650000, 5),
];

echo "\n=== DATA PRODUK ===\n";
foreach ($produkList as $produk) {
    echo $produk->info() . "\n";
}

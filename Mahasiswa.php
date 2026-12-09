<?php

declare(strict_types=1);

class Mahasiswa
{
    public function __construct(
        private string $nim,
        private string $nama,
        private string $prodi,
        private float $ipk
    ) {
    }

    public function info(): string
    {
        $ipkFormatted = number_format($this->ipk, 2);

        return "{$this->nim} - {$this->nama} ({$this->prodi}) | IPK: {$ipkFormatted}";
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return 'Cumlaude';
        }

        if ($this->ipk >= 3.00) {
            return 'Sangat Memuaskan';
        }

        return 'Memuaskan';
    }
}

<?php

namespace App\Models;

class Mahasiswa
{
    public string $nama;
    public string $nim;

    public function __construct(string $nama, string $nim)
    {
        $this->nama = $nama;
        $this->nim = $nim;
    }
}
<?php

declare(strict_types=1);

namespace Pbo\Contracts;

interface Notifikasi
{
    public function kirim(string $pesan): string;
}

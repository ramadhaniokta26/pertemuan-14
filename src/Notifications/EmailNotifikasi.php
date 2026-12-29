<?php

declare(strict_types=1);

namespace Pbo\Notifications;

use Pbo\Contracts\Notifikasi;

class EmailNotifikasi implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "Email terkirim: {$pesan}";
    }
}

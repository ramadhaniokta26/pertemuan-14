<?php

declare(strict_types=1);

namespace Pbo\Factories;

use InvalidArgumentException;
use Pbo\Contracts\Notifikasi;
use Pbo\Notifications\EmailNotifikasi;
use Pbo\Notifications\WhatsAppNotifikasi;

class NotifikasiFactory
{
    public static function buat(string $jenis): Notifikasi
    {
        return match (strtolower(trim($jenis))) {
            'email' => new EmailNotifikasi(),
            'wa', 'whatsapp' => new WhatsAppNotifikasi(),
            default => throw new InvalidArgumentException("Jenis notifikasi tidak dikenal: {$jenis}"),
        };
    }
}

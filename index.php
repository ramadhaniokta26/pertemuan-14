<?php

declare(strict_types=1);

use Pbo\Factories\NotifikasiFactory;
use Pbo\Services\Rapor;
use Pbo\Strategies\Berbobot;
use Pbo\Strategies\RataRata;

spl_autoload_register(function (string $class): void {
    $prefix = 'Pbo\\';
    $baseDir = __DIR__ . '/src/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// 1. Factory Pattern
$email = NotifikasiFactory::buat('email');
echo $email->kirim('Nilai semester sudah terbit.') . PHP_EOL;

$wa = NotifikasiFactory::buat('wa');
echo $wa->kirim('Jangan lupa kumpulkan tugas.') . PHP_EOL;

try {
    NotifikasiFactory::buat('sms');
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}

// 2. Strategy Pattern
$rapor = new Rapor(new RataRata());
echo 'Rata-rata [80, 90, 100]: ' . $rapor->nilaiAkhir([80, 90, 100]) . PHP_EOL;

$rapor->setStrategi(new Berbobot());
echo 'Berbobot [80, 70, 90] (30/30/40): ' . $rapor->nilaiAkhir([80, 70, 90]) . PHP_EOL;

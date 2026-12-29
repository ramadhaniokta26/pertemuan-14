<?php

declare(strict_types=1);

namespace Pbo\Strategies;

use InvalidArgumentException;
use Pbo\Contracts\StrategiNilai;

class Berbobot implements StrategiNilai
{
    private float $bobotTugas;
    private float $bobotUts;
    private float $bobotUas;

    public function __construct(
        float $bobotTugas = 0.30,
        float $bobotUts = 0.30,
        float $bobotUas = 0.40
    ) {
        $this->bobotTugas = $bobotTugas;
        $this->bobotUts = $bobotUts;
        $this->bobotUas = $bobotUas;
    }

    public function hitung(array $nilai): float
    {
        if (count($nilai) < 3) {
            throw new InvalidArgumentException('Nilai berbobot membutuhkan minimal 3 komponen: [tugas, uts, uas].');
        }

        [$tugas, $uts, $uas] = [
            (float) $nilai[0],
            (float) $nilai[1],
            (float) $nilai[2],
        ];

        $hasil = ($tugas * $this->bobotTugas)
            + ($uts * $this->bobotUts)
            + ($uas * $this->bobotUas);

        return round($hasil, 2);
    }
}

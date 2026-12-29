<?php

declare(strict_types=1);

namespace Pbo\Services;

use Pbo\Contracts\StrategiNilai;

class Rapor
{
    private StrategiNilai $strategi;

    public function __construct(StrategiNilai $strategi)
    {
        $this->strategi = $strategi;
    }

    public function setStrategi(StrategiNilai $strategi): void
    {
        $this->strategi = $strategi;
    }

    /**
     * @param array<int, float|int> $nilai
     */
    public function nilaiAkhir(array $nilai): float
    {
        return $this->strategi->hitung($nilai);
    }
}

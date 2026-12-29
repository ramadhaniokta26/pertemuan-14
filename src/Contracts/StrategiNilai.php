<?php

declare(strict_types=1);

namespace Pbo\Contracts;

interface StrategiNilai
{
    /**
     * @param array<int, float|int> $nilai
     */
    public function hitung(array $nilai): float;
}

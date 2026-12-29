<?php

declare(strict_types=1);

namespace Pbo\Strategies;

use Pbo\Contracts\StrategiNilai;

class RataRata implements StrategiNilai
{
    public function hitung(array $nilai): float
    {
        if ($nilai === []) {
            return 0.0;
        }

        $total = array_sum(array_map('floatval', $nilai));
        return round($total / count($nilai), 2);
    }
}

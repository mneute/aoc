<?php

declare(strict_types=1);

namespace App\Year2026\Day01;

use App\AbstractPuzzle;
use App\Result;

final class Day01 extends AbstractPuzzle
{
    public function run(): Result
    {
        $ids = [];
        foreach ($this->readFgile() as $line) {
            $id = (int) $line;

            $ids[$id] = ($ids[$id] ?? 0) + 1;
        }

        $part1 = $part2 = 1;
        for ($i = 0; $i < 3; ++$i) {
            \assert([] !== $ids);
            $countMax = max($ids);
            $countMin = min($ids);

            $idMax = array_search($countMax, $ids, true);
            $idMin = array_search($countMin, $ids, true);
            \assert(\is_int($idMax) && \is_int($idMin));
            unset($ids[$idMax], $ids[$idMin]);

            $part1 *= $idMax;
            $part2 *= $idMin;
        }

        return new Result($part1, $part2);
    }
}

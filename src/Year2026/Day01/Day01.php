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
        foreach ($this->readFile() as $line) {
            $id = (int) $line;

            $ids[$id] = ($ids[$id] ?? 0) + 1;
        }

        $part1 = $part2 = 1;
        for ($i = 0; $i < 3; ++$i) {
            \assert([] !== $ids);
            $valueMax = max($ids);
            $valueMin = min($ids);
            $idMax = array_find_key($ids, static fn (int $value): bool => $value === $valueMax) ?? throw new \LogicException(\sprintf('Cannot find value %d in array', $valueMax));
            $idMin = array_find_key($ids, static fn (int $value): bool => $value === $valueMin) ?? throw new \LogicException(\sprintf('Cannot find value %d in array', $valueMin));

            $part1 *= $idMax;
            $part2 *= $idMin;

            unset($ids[$idMax], $ids[$idMin]);
        }

        return new Result($part1, $part2);
    }
}

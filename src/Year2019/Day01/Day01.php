<?php

declare(strict_types=1);

namespace App\Year2019\Day01;

use App\AbstractPuzzle;
use App\Result;

final class Day01 extends AbstractPuzzle
{
    public function run(): Result
    {
        $part1 = $part2 = 0;

        foreach ($this->readFile() as $line) {
            $fuel = $this->fuelConsumption((int) $line);
            $part1 += $fuel;
            $part2 += $fuel;

            while ($fuel >= 9) {
                $fuel = $this->fuelConsumption($fuel);
                $part2 += $fuel;
            }
        }

        return new Result($part1, $part2);
    }

    private function fuelConsumption(int $value): int
    {
        return ((int) floor($value / 3)) - 2;
    }
}

<?php

declare(strict_types=1);

namespace App\Year2020\Day13;

use App\AbstractPuzzle;
use App\Result;

final class Day13 extends AbstractPuzzle
{
    public function run(): Result
    {
        $file = file($this->getFilePath(), \FILE_IGNORE_NEW_LINES) ?: throw new \RuntimeException('Unable to read file');

        $currTime = (int) $file[0];
        $buses = $file[1]
            |> (static fn (string $str): array => explode(',', $str))
            |> (static fn (array $array): array => array_filter($array, is_numeric(...)))
            |> (static fn (array $array): array => array_map(intval(...), $array));

        $minWaitingTime = $part1 = \PHP_INT_MAX;
        foreach ($buses as $bus) {
            $waitingTime = (int) ((ceil($currTime / $bus) * $bus) - $currTime);

            if ($waitingTime >= $minWaitingTime) continue;

            $minWaitingTime = $waitingTime;
            $part1 = $bus * $waitingTime;
        }

        return new Result($part1, 0);
    }
}

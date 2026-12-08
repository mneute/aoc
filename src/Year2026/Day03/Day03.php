<?php

declare(strict_types=1);

namespace App\Year2026\Day03;

use App\AbstractPuzzle;
use App\Result;

final class Day03 extends AbstractPuzzle
{
    private const string TREE = '#';
    private const string SOIL = '.';

    /** @var list<list<string>> */
    private array $map;
    private int $mapSize;

    public function run(): Result
    {
        $this->map = $this->getFilePath()
            |> (static fn (string $path): array => file($path, \FILE_IGNORE_NEW_LINES) ?: throw new \RuntimeException('Cannot open file'))
            |> (static fn (array $lines): array => array_map(str_split(...), $lines));
        $this->mapSize = \count($this->map);

        $part1 = $part2 = 0;
        foreach ($this->map as $i => $line) {
            foreach ($line as $j => $value) {
                if (self::TREE !== $value) continue;

                $regularSquares = $this->countRegularSquares($i, $j);
                $part1 += $regularSquares;

                $part2 += $regularSquares;
                $part2 += $this->countRotatedSquares($i, $j);
            }
        }

        return new Result($part1, $part2);
    }

    private function countRegularSquares(int $i, int $j): int
    {
        $squares = 0;
        $step = 1;

        while (($j + $step) < $this->mapSize) {
            $coordinates = [
                [$i, $j + $step],
                [$i + $step, $j],
                [$i + $step, $j + $step],
            ];
            if (array_all($coordinates, $this->isTree(...))) ++$squares;

            ++$step;
        }

        return $squares;
    }

    private function countRotatedSquares(int $i, int $j): int
    {
        $squares = 0;
        $stepI = 1;

        while (($i + $stepI) < $this->mapSize) {
            $stepJ = 1;
            while (($j + $stepJ) < $this->mapSize) {
                $coordinates = [
                    [$i + $stepI, $j + $stepJ],
                    [$i + $stepI + $stepJ, $j + $stepJ - $stepI],
                    [$i + $stepJ, $j - $stepI],
                ];

                if (array_all($coordinates, $this->isTree(...))) ++$squares;

                ++$stepJ;
            }

            ++$stepI;
        }

        return $squares;
    }

    /**
     * @param array{int, int} $coord
     */
    private function isTree(array $coord): bool
    {
        return self::TREE === ($this->map[$coord[0]][$coord[1]] ?? self::SOIL);
    }
}

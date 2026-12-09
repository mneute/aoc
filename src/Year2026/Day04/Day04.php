<?php

declare(strict_types=1);

namespace App\Year2026\Day04;

use App\AbstractPuzzle;
use App\Result;

final class Day04 extends AbstractPuzzle
{
    public function run(): Result
    {
        $part1 = 0;
        $fullInput = '';
        foreach ($this->readFile() as $line) {
            $part1 += $this->getSmallerPatternSizePossible($line);
            $fullInput .= $line;
        }

        return new Result(
            $part1,
            $this->getSmallerPatternSizePossible($fullInput)
        );
    }

    private function getSmallerPatternSizePossible(string $line): int
    {
        /** @var array<string, list<int>> $knownPositions */
        $knownPositions = [];

        $length = \strlen($line);
        for ($i = 0; $i < $length; ++$i) {
            if ('?' !== ($char = $line[$i])) {
                $knownPositions[$char][] = $i;
            }
        }

        if (\in_array(\count($knownPositions), [0, 1], true)) return 1;

        foreach (range(\count($knownPositions), $length) as $patternSize) {
            $cache = [];
            foreach ($knownPositions as $letter => $positions) {
                foreach ($positions as $position) {
                    $modulo = $position % $patternSize;
                    if ($letter !== ($cache[$modulo] ?? $letter)) continue 3;
                    $cache[$modulo] = $letter;
                }
            }

            return $patternSize;
        }

        throw new \RuntimeException(\sprintf('Could not find a pattern in line "%s"', $line));
    }
}

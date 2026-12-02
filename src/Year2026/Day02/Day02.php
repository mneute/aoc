<?php

declare(strict_types=1);

namespace App\Year2026\Day02;

use App\AbstractPuzzle;
use App\Result;

final class Day02 extends AbstractPuzzle
{
    private const string WAYPOINTS = 'roygbv';

    public function run(): Result
    {
        $program = $this->getFilePath()
            |> (static fn (string $path): string => file_get_contents($path) ?: throw new \RuntimeException('Unable to read file'))
            |> trim(...)
            |> str_split(...);

        $rearrangedProgram = $program;
        usort($rearrangedProgram, $this->compare(...));

        return new Result(
            $this->getProgramScore($program),
            $this->getProgramScore($rearrangedProgram)
        );
    }

    private function compare(string $a, string $b): int
    {
        if ($a === $b) return 0;

        $posA = strpos(self::WAYPOINTS, $a);
        if (false === $posA) throw new \RuntimeException(\sprintf('Invalid instruction : %s', $a));

        $posB = strpos(self::WAYPOINTS, $b);
        if (false === $posB) throw new \RuntimeException(\sprintf('Invalid instruction : %s', $b));

        if (0 === $posA) return -1;
        if (0 === $posB) return 1;

        return $posB - $posA;
    }

    /**
     * @param list<string> $program
     */
    private function getProgramScore(array $program): int
    {
        $patternSize = \strlen(self::WAYPOINTS);

        $score = $position = 0;

        foreach ($program as $instruction) {
            $next = strpos(self::WAYPOINTS, $instruction);
            if (false === $next) throw new \RuntimeException(\sprintf('Invalid instruction : %s', $instruction));

            if ($position === $next) {
                $score += $patternSize;
            } else {
                $steps = $next - $position;

                $score += (($steps % $patternSize) + $patternSize) % $patternSize;
            }
            $position = $next;
        }

        return $score;
    }
}

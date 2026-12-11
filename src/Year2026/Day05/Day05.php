<?php

declare(strict_types=1);

namespace App\Year2026\Day05;

use App\AbstractPuzzle;
use App\Result;
use Ds\Queue;

final class Day05 extends AbstractPuzzle
{
    /** @var array<string, \Closure> */
    private array $functions = [];

    public function run(): Result
    {
        $keys = $this->getFilePath()
            |> (static fn (string $path): string => file_get_contents($path) ?: throw new \RuntimeException('Cannot open file'))
            |> (static function (string $content): array {
                preg_match_all('#\[([^\]]+)]#', $content, $matches, \PREG_PATTERN_ORDER);

                return $matches[1];
            });

        foreach ($keys as $key) {
            $this->functions[$key] = $this->getClosureForKey($key);
        }

        return new Result(
            $this->getSumOfAllPossibleValues(3),
            $this->getSumOfAllPossibleValues(\PHP_INT_MAX)
        );
    }

    /**
     * @return \Closure(string): string
     */
    private function getClosureForKey(string $key): \Closure
    {
        if ('bksp' === $key) {
            return static function (string $value): string {
                $result = 1 === \strlen($value) ? '0' : substr($value, 0, -1);

                return self::isTooLong($result) ? $value : $result;
            };
        }
        if ('oct' === $key) {
            return static function (string $value): string {
                $result = decoct((int) $value);

                return self::isTooLong($result) ? $value : $result;
            };
        }
        if (1 === preg_match('/(\d)->(\d)/', $key, $matches)) {
            return static function (string $value) use ($matches): string {
                $result = str_replace($matches[1], $matches[2], $value);

                return self::isTooLong($result) ? $value : $result;
            };
        }
        if (1 === preg_match('/\/(\d)/', $key, $matches)) {
            return static function (string $value) use ($matches): string {
                $result = (string) (int) floor(((int) $value) / $matches[1]);

                return self::isTooLong($result) ? $value : $result;
            };
        }
        if (1 === preg_match('/\*(\d)/', $key, $matches)) {
            return static function (string $value) use ($matches): string {
                $result = (string) (((int) $value) * $matches[1]);

                return self::isTooLong($result) ? $value : $result;
            };
        }
        if (is_numeric($key)) {
            return static function (string $value) use ($key): string {
                $result = '0' === $value ? $key : $value . $key;

                return self::isTooLong($result) ? $value : $result;
            };
        }

        throw new \InvalidArgumentException(\sprintf('Unknown key : %s', $key));
    }

    private function getSumOfAllPossibleValues(int $maxKeyPressed): int
    {
        $possibleValues = [];

        /** @var Queue<array{string, int}> $queue */
        $queue = new Queue();
        $queue->push(['0', 0]);

        foreach ($queue as [$display, $keyPressed]) {
            if ($keyPressed >= $maxKeyPressed) continue;

            foreach ($this->functions as $function) {
                $result = $function($display);
                if (\in_array($result, $possibleValues, true)) continue;

                $possibleValues[] = $result;
                $queue->push([$result, $keyPressed + 1]);
            }
        }

        return array_reduce(
            $possibleValues,
            static fn (int $carry, string $value): int => $carry + ((int) $value),
            0
        );
    }

    private static function isTooLong(string $value): bool
    {
        return 4 < \strlen($value);
    }
}

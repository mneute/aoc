<?php

declare(strict_types=1);

namespace App\Year2026\Day05;

use App\AbstractPuzzle;
use App\Result;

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
            $this->functions[$key] = $this->convertInput($key);
        }

        $values = [];
        foreach (range(1, 3) as $nbPresses) {
            $values = array_merge(
                $values,
                $this->getAllPossibleValues('0', $nbPresses)
            );
        }
        $values = array_values(array_unique($values));

        return new Result(array_sum($values), 0);
    }

    /**
     * @return \Closure(string): string
     */
    private function convertInput(string $input): \Closure
    {
        if ('bksp' === $input) {
            return static fn (string $value): string => 1 === \strlen($value) ? '0' : substr($value, 0, -1);
        }
        if ('oct' === $input) {
            return static fn (string $value): string => decoct((int) $value);
        }
        if (1 === preg_match('/(\d)->(\d)/', $input, $matches)) {
            return static fn (string $value): string => str_replace($matches[1], $matches[2], $value);
        }
        if (1 === preg_match('/\/(\d)/', $input, $matches)) {
            return static fn (string $value): string => (string) (int) floor(((int) $value) / $matches[1]);
        }
        if (1 === preg_match('/\*(\d)/', $input, $matches)) {
            return static fn (string $value): string => (string) (((int) $value) * $matches[1]);
        }
        if (is_numeric($input)) {
            return static fn (string $value): string => '0' === $value ? $input : $value . $input;
        }

        throw new \InvalidArgumentException(\sprintf('Unknown input : %s', $input));
    }

    /**
     * @param int<1, 3> $nbPresses
     *
     * @return list<int>
     */
    private function getAllPossibleValues(string $input, int $nbPresses): array
    {
        $values = [];
        foreach ($this->functions as $closure) {
            if (1 === $nbPresses) {
                $values[] = $closure($input);
            } else {
                $values = $closure($input)
                    |> (fn (string $v): array => $this->getAllPossibleValues($v, $nbPresses - 1))
                    |> (static fn (array $v): array => array_merge($values, $v));
            }
        }

        return array_values(array_unique($values));
    }
}

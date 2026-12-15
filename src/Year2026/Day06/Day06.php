<?php

declare(strict_types=1);

namespace App\Year2026\Day06;

use App\AbstractPuzzle;
use App\Result;

final class Day06 extends AbstractPuzzle
{
    /** @var array<int, list<int>> */
    private array $bridges = [];

    /** @var list<int> */
    private array $corners = [];

    /** @var list<int> */
    private array $sides = [];

    /** @var list<int> */
    private array $middles = [];

    /** @var array<int, array<int, int>> */
    private array $map = [];
    private int $size = 1;

    public function run(): Result
    {
        foreach ($this->readFile() as $line) {
            [$point, $connections] = explode('-', $line);
            foreach (explode(',', $connections) as $connection) {
                $this->bridges[(int) $point][] = (int) $connection;
                $this->bridges[(int) $connection][] = (int) $point;
            }
        }
        foreach ($this->bridges as $point => $connections) {
            match (\count($connections)) {
                2 => ($this->corners[] = $point),
                3 => ($this->sides[] = $point),
                4 => ($this->middles[] = $point),
                default => throw new \RuntimeException(\sprintf('Unexpected number of connections : %d', \count($connections))),
            };
        }
        \assert(4 === \count($this->corners));

        $this->buildFirstLine();
        $this->buildRestOfTheMap();

        print_r($this->map);
        var_dump($this->size);

        return new Result(0, 0);
    }

    private function buildFirstLine(): void
    {
        $this->map = [[$current = array_shift($this->corners)]];
        while (true) {
            $next = array_find($this->bridges[$current], function (int $connection): bool {
                if (\is_int($key = array_search($connection, $this->sides, true))) {
                    array_splice($this->sides, $key, 1);

                    return true;
                }

                return false;
            });

            if (\is_int($next)) {
                $this->map[0][$this->size] = $next;
                $current = $next;
                ++$this->size;

                continue;
            }

            $next = array_find($this->bridges[$current], function (int $connection): bool {
                if (\is_int($key = array_search($connection, $this->corners, true))) {
                    array_splice($this->corners, $key, 1);

                    return true;
                }

                return false;
            });
            \assert(\is_int($next));

            $this->map[0][$this->size] = $next;
            ++$this->size;
            break;
        }
        \assert(1 === ($this->size % 2), 'The size should be an odd number');
    }

    private function buildRestOfTheMap(): void
    {
        for ($line = 1; $line < $this->size; ++$line) {
            for ($column = 0; $column < $this->size; ++$column) {
                if (0 === $column || $column === ($this->size - 1)) {
                    // TODO
                }
            }
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Year2019\Day02;

use App\AbstractPuzzle;
use App\Result;

final class Day02 extends AbstractPuzzle
{
    public function run(): Result
    {
        /** @var array<int, int> $input */
        $input = $this->getFilePath()
            |> (static fn (string $path): string => file_get_contents($path) ?: throw new \RuntimeException('Unable to read file'))
            |> trim(...)
            |> (static fn (string $content): array => explode(',', $content))
            |> (static fn (array $array): array => array_map(intval(...), $array));

        if (!$this->test) {
            $input[1] = 12;
            $input[2] = 2;
        }

        $step = 0;
        while (true) {
            $address = $step * 4;
            $instruction = $input[$address] ?? throw new \RuntimeException('Address not found : ' . $address);

            if (99 === $instruction) break;
            $firstAddress = $input[$address + 1] ?? throw new \RuntimeException('Address not found : ' . $address + 1);
            $secondAddress = $input[$address + 2] ?? throw new \RuntimeException('Address not found : ' . $address + 2);
            $target = $input[$address + 3] ?? throw new \RuntimeException('Address not found : ' . $address + 3);

            if (1 === $instruction) {
                $input[$target] = $input[$firstAddress] + $input[$secondAddress];
            } elseif (2 === $instruction) {
                $input[$target] = $input[$firstAddress] * $input[$secondAddress];
            } else {
                throw new \RuntimeException('Invalid instruction: ' . $instruction);
            }
            ++$step;
        }

        return new Result($input[0], 0);
    }
}

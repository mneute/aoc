<?php

declare(strict_types=1);

namespace App\Year2026\Day05;

/**
 * Array that works by dichotomy to insert the given element at the right place, ensuring that the elements are always sorted.
 *
 * @implements \IteratorAggregate<string>
 */
final class SelfSortingArray implements \IteratorAggregate, \Countable
{
    /** @var list<string> */
    private array $elements = [];

    public function insert(string $element): void
    {
        if ([] === $this->elements) {
            $this->elements[] = $element;

            return;
        }

        $index = $this->getIndexFor($element);

        if (strcmp($element, $this->elements[$index]) <= 0) {
            array_splice($this->elements, $index, 0, [$element]);
        } else {
            array_splice($this->elements, $index + 1, 0, [$element]);
        }
    }

    public function contains(string $element): bool
    {
        if ([] === $this->elements) return false;

        return $element === $this->elements[$this->getIndexFor($element)];
    }

    /** @return list<string> */
    public function toArray(): array
    {
        return $this->elements;
    }

    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->elements);
    }

    public function count(): int
    {
        return \count($this->elements);
    }

    private function getIndexFor(string $element): int
    {
        $start = 0;
        $end = $this->count() - 1;
        while ($start !== $end) {
            $middle = (int) floor($start + (($end - $start) / 2));

            $comparison = strcmp($element, $this->elements[$middle]);
            if ($comparison < 0) {
                $end = $middle;
            } elseif ($comparison > 0) {
                $start = $middle + 1;
            } else {
                // We are lucky and found a perfect match, no need to go further
                return $middle;
            }
        }

        return $start;
    }
}

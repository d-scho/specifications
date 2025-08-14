<?php

declare(strict_types=1);

namespace DScho\Specifications;

/**
 * @template T
 */
abstract readonly class Specification
{
    /**
     * @param Specification<T> $other
     * @return Specification<T>
     */
    public function and(Specification $other): Specification
    {
        return new AndSpecification($this, $other);
    }

    /**
     * @param Specification<T> $other
     * @return Specification<T>
     */
    public function andNot(Specification $other): Specification
    {
        return new AndNotSpecification($this, $other);
    }

    /**
     * @param Specification<T> $other
     * @return Specification<T>
     */
    public function or(Specification $other): Specification
    {
        return new OrSpecification($this, $other);
    }

    /**
     * @param Specification<T> $other
     * @return Specification<T>
     */
    public function orNot(Specification $other): Specification
    {
        return new OrNotSpecification($this, $other);
    }

    /**
     * @return Specification<T>
     */
    public function not(): Specification
    {
        return new NotSpecification($this);
    }

    /**
     * @param T $candidate
     */
    public abstract function isSatisfiedBy(mixed $candidate): bool;
}
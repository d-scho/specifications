<?php
/*
 * This file is part of d-scho/specifications.
 *
 * (c) 2025 David Schönhofen
 *
 * Licensed under the BSD 2-Clause License.
 * See the LICENSE file for full license information.
 */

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
    final public function and(Specification $other): Specification
    {
        return new AndSpecification($this, $other);
    }

    /**
     * @param Specification<T> $other
     * @return Specification<T>
     */
    final public function andNot(Specification $other): Specification
    {
        return new AndNotSpecification($this, $other);
    }

    /**
     * @param Specification<T> $other
     * @return Specification<T>
     */
    final public function or(Specification $other): Specification
    {
        return new OrSpecification($this, $other);
    }

    /**
     * @param Specification<T> $other
     * @return Specification<T>
     */
    final public function orNot(Specification $other): Specification
    {
        return new OrNotSpecification($this, $other);
    }

    /**
     * @return Specification<T>
     */
    final public function not(): Specification
    {
        return new NotSpecification($this);
    }

    /**
     * @param T $candidate
     */
    public abstract function isSatisfiedBy(mixed $candidate): bool;
}
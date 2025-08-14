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
 *
 * @extends Specification<T>
 */
final readonly class AndNotSpecification extends Specification
{
    /**
     * @param Specification<T> $leftCondition
     * @param Specification<T> $rightCondition
     */
    public function __construct(
        private Specification $leftCondition,
        private Specification $rightCondition,
    ) {
    }

    /**
     * @param T $candidate
     */
    public function isSatisfiedBy($candidate): bool
    {
        return $this->leftCondition->isSatisfiedBy($candidate) && $this->rightCondition->isSatisfiedBy($candidate) != true;
    }
}
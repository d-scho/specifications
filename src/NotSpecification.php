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
final readonly class NotSpecification extends Specification
{
    /**
     * @param Specification<T> $wrapped
     */
    public function __construct(
        private Specification $wrapped,
    ) {
    }

    /**
     * @param T $candidate
     */
    public function isSatisfiedBy($candidate): bool
    {
        return !$this->wrapped->isSatisfiedBy($candidate);
    }
}
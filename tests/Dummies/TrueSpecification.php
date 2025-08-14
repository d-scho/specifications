<?php

namespace Tests\Dummies;

use DScho\Specifications\Specification;

/**
 * @extends Specification<bool>
 */
final readonly class TrueSpecification extends Specification
{
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return $candidate === true;
    }
}
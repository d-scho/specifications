<?php

declare(strict_types=1);

use DScho\Specifications\Specification;
use PHPUnit\Framework\TestCase;

final class SpecificationTest extends TestCase
{
    public function test_and_specification(): void
    {
        // arrange
        $trueSpecification = $this->getTrueSpecification();
        $falseSpecification = $this->getFalseSpecification();

        // act & assert
        self::assertTrue($trueSpecification->and($trueSpecification)->isSatisfiedBy(true));
        self::assertTrue($falseSpecification->and($falseSpecification)->isSatisfiedBy(false));

        self::assertFalse($trueSpecification->and($falseSpecification)->isSatisfiedBy(true));
        self::assertFalse($falseSpecification->and($trueSpecification)->isSatisfiedBy(true));
        self::assertFalse($trueSpecification->and($falseSpecification)->isSatisfiedBy(false));
        self::assertFalse($falseSpecification->and($trueSpecification)->isSatisfiedBy(false));
    }

    public function test_and_not_specification(): void
    {
        // arrange
        $trueSpecification = $this->getTrueSpecification();
        $falseSpecification = $this->getFalseSpecification();

        // act & assert
        self::assertTrue($trueSpecification->andNot($falseSpecification)->isSatisfiedBy(true));
        self::assertTrue($falseSpecification->andNot($trueSpecification)->isSatisfiedBy(false));

        self::assertFalse($trueSpecification->andNot($trueSpecification)->isSatisfiedBy(true));
        self::assertFalse($falseSpecification->andNot($falseSpecification)->isSatisfiedBy(true));
        self::assertFalse($trueSpecification->andNot($trueSpecification)->isSatisfiedBy(false));
        self::assertFalse($falseSpecification->andNot($falseSpecification)->isSatisfiedBy(false));
    }

    /**
     * @return Specification<bool>
     */
    private function getTrueSpecification(): Specification
    {
        return new readonly class extends Specification {
            public function isSatisfiedBy($candidate): bool
            {
                return $candidate === true;
            }
        };
    }

    /**
     * @return Specification<bool>
     */
    private function getFalseSpecification(): Specification
    {
        return new readonly class extends Specification {
            public function isSatisfiedBy($candidate): bool
            {
                return $candidate === false;
            }
        };
    }
}
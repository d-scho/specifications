<?php

declare(strict_types=1);

namespace Tests;

use Tests\Dummies\FalseSpecification;
use Tests\Dummies\TrueSpecification;
use PHPUnit\Framework\TestCase;

final class SpecificationTest extends TestCase
{
    public function test_and_specification(): void
    {
        // arrange
        $isTrue = new TrueSpecification;
        $isFalse = new FalseSpecification;

        // act & assert
        self::assertTrue($isTrue->and($isTrue)->isSatisfiedBy(true));
        self::assertFalse($isTrue->and($isTrue)->isSatisfiedBy(false));
        self::assertFalse($isTrue->and($isFalse)->isSatisfiedBy(true));
        self::assertFalse($isTrue->and($isFalse)->isSatisfiedBy(false));
        self::assertFalse($isFalse->and($isTrue)->isSatisfiedBy(true));
        self::assertFalse($isFalse->and($isTrue)->isSatisfiedBy(false));
        self::assertFalse($isFalse->and($isFalse)->isSatisfiedBy(true));
        self::assertTrue($isFalse->and($isFalse)->isSatisfiedBy(false));
    }

    public function test_and_not_specification(): void
    {
        // arrange
        $isTrue = new TrueSpecification;
        $isFalse = new FalseSpecification;

        // act & assert
        self::assertFalse($isTrue->andNot($isTrue)->isSatisfiedBy(true));
        self::assertFalse($isTrue->andNot($isTrue)->isSatisfiedBy(false));
        self::assertTrue($isTrue->andNot($isFalse)->isSatisfiedBy(true));
        self::assertFalse($isTrue->andNot($isFalse)->isSatisfiedBy(false));
        self::assertFalse($isFalse->andNot($isTrue)->isSatisfiedBy(true));
        self::assertTrue($isFalse->andNot($isTrue)->isSatisfiedBy(false));
        self::assertFalse($isFalse->andNot($isFalse)->isSatisfiedBy(true));
        self::assertFalse($isFalse->andNot($isFalse)->isSatisfiedBy(false));
    }

    public function test_or_specification(): void
    {
        // arrange
        $isTrue = new TrueSpecification;
        $isFalse = new FalseSpecification;

        // act & assert
        self::assertTrue($isTrue->or($isTrue)->isSatisfiedBy(true));
        self::assertFalse($isTrue->or($isTrue)->isSatisfiedBy(false));
        self::assertTrue($isTrue->or($isFalse)->isSatisfiedBy(true));
        self::assertTrue($isTrue->or($isFalse)->isSatisfiedBy(false));
        self::assertTrue($isFalse->or($isTrue)->isSatisfiedBy(true));
        self::assertTrue($isFalse->or($isTrue)->isSatisfiedBy(false));
        self::assertFalse($isFalse->or($isFalse)->isSatisfiedBy(true));
        self::assertTrue($isFalse->or($isFalse)->isSatisfiedBy(false));
    }

    public function test_or_not_specification(): void
    {
        // arrange
        $isTrue = new TrueSpecification;
        $isFalse = new FalseSpecification;

        // act & assert
        self::assertTrue($isTrue->orNot($isTrue)->isSatisfiedBy(true));
        self::assertTrue($isTrue->orNot($isTrue)->isSatisfiedBy(false));
        self::assertTrue($isTrue->orNot($isFalse)->isSatisfiedBy(true));
        self::assertFalse($isTrue->orNot($isFalse)->isSatisfiedBy(false));
        self::assertFalse($isFalse->orNot($isTrue)->isSatisfiedBy(true));
        self::assertTrue($isFalse->orNot($isTrue)->isSatisfiedBy(false));
        self::assertTrue($isFalse->orNot($isFalse)->isSatisfiedBy(true));
        self::assertTrue($isFalse->orNot($isFalse)->isSatisfiedBy(false));
    }

    public function test_not_specification(): void
    {
        // arrange
        $isTrue = new TrueSpecification;
        $isFalse = new FalseSpecification;

        // act & assert
        self::assertFalse($isTrue->not()->isSatisfiedBy(true));
        self::assertTrue($isTrue->not()->isSatisfiedBy(false));
        self::assertTrue($isFalse->not()->isSatisfiedBy(true));
        self::assertFalse($isFalse->not()->isSatisfiedBy(false));
    }
}
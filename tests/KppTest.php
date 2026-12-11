<?php

namespace Anper\RussianId\Tests;

use Anper\RussianId\Kpp;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class KppTest extends TestCase
{
    public static function validKppProvider(): array
    {
        return [
            ['514944513'],
            [114944513],
            ['0108A4934'],
        ];
    }

    public static function invalidKppProvider(): array
    {
        return [
            ['123abc'],
            [1],
            [[]],
            [null],
            [1.0],
            [new \DateTime()],
        ];
    }

    /**
     * @dataProvider validKppProvider
     */
    #[DataProvider('validKppProvider')]
    public function testValid($value): void
    {
        $this->assertTrue((new Kpp())->__invoke($value));
    }

    /**
     * @dataProvider invalidKppProvider
     */
    #[DataProvider('invalidKppProvider')]
    public function testInvalidKpp($value): void
    {
        $this->assertFalse((new Kpp())->__invoke($value));
    }
}

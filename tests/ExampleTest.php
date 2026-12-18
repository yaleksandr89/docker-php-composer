<?php

declare(strict_types=1);

namespace Yaleksandr\PhpProjectSkeleton\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Yaleksandr\PhpProjectSkeleton\Example;

final class ExampleTest extends TestCase
{
    #[TestDox('Повторяет строку заданное число раз')]
    public function testRepeatsValue(): void
    {
        self::assertSame('ababab', (new Example())->repeat('ab', 3));
        self::assertSame('', (new Example())->repeat('ab', 0));
        self::assertSame('aaaaaaaaaa', (new Example())->repeat('a', 10));
    }

    #[TestDox('Отклоняет отрицательное число повторений')]
    public function testRejectsNegativeCount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new Example())->repeat('a', -1);
    }

    #[TestDox('Отклоняет число повторений выше предела')]
    public function testRejectsCountAboveLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new Example())->repeat('a', 11);
    }
}

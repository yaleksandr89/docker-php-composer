<?php

declare(strict_types=1);

namespace Yaleksandr\PhpProjectSkeleton;

use InvalidArgumentException;

final class Example
{
    public function repeat(string $value, int $count): string
    {
        if ($count < 0 || $count > 10) {
            throw new InvalidArgumentException('Count must be between 0 and 10.');
        }

        return str_repeat($value, $count);
    }
}

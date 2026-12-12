<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

final class EnvironmentTest extends TestCase
{
    public function testPhpRuntimeIsSupported(): void
    {
        $this->assertGreaterThanOrEqual(80200, PHP_VERSION_ID);
    }
}

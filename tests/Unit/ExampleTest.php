<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    #[Test]
    public function assertion_KhiKiemTraTrue_TraVeTrue(): void
    {
        $this->assertTrue(true);
    }
}

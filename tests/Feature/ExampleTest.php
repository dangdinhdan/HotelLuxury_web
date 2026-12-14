<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function clientIndex_KhiTruyCapTrangChu_TraVeStatus200(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}

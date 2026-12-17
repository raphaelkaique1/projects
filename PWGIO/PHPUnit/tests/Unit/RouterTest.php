<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    #[Test]
    public function it_registers_a_route(): void
    {
        // Arrange: given that we have a router object
        $router = new \App\Router();

        // Act: when we call a register method
        $router->register(
            requestMethod: \App\Immutables\HttpRequestMethod::GET,
            route: '/',
            action: [\App\Controllers\Home::class, 'index']
        );

        $expectedArray = [
            'GET' => [
                '/' => [\App\Controllers\Home::class, 'index']
            ]
        ];

        // Assert: then we assert route was registered
        $this->assertSame(
            expected: $expectedArray,
            actual: $router->routes()
        );
    }
}
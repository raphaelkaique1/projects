<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Router;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    #[Test]
    public function it_registers_a_route(): void
    {
        $routerRegister = (new \ReflectionMethod(
            objectOrMethod: \App\Router::class,
            method: 'register'
        ))->invoke(
            // Arrange: given that we have a router object
            object: new \App\Router(),
            // Act: when we call a register method
            requestMethod: \App\Immutables\HttpRequestMethod::GET,
            route: '/',
            action: [\App\Controllers\Home::class, 'index']
        );

        // Assert: then we assert route was registered
        $this->assertSame(
            expected: [
                'GET' => [
                    '/' => [\App\Controllers\Home::class, 'index']
                ]
            ],
            actual: $routerRegister->routes()
        );
    }

    #[Test]
    public function it_registers_a_get_route(): void
    {
        // Arrange: given that we have a router object
        $router = new \App\Router();

        // Act: when we call a register method
        $router->get(
            route: '/',
            action: [\App\Controllers\Home::class, 'index']
        );

        // Assert: then we assert route was registered
        $this->assertSame(
            expected: [
                'GET' => [
                    '/' => [\App\Controllers\Home::class, 'index']
                ]
            ],
            actual: $router->routes()
        );
    }

    #[Test]
    public function there_are_no_routes_when_router_is_created(): void
    {
        $this->assertEmpty(
            actual: (new Router())->routes()
        );
    }
}

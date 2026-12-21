<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Router;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private Router $router;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        // Arrange: given that we have a router object
        $this->router = new Router();
    }

    #[Test]
    public function it_registers_a_route(): void
    {
        $routerRegister = (new \ReflectionMethod(
            objectOrMethod: $this->router::class,
            method: 'register'
        ))->invoke(
            object: $this->router,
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
        // Act: when we call a register method
        $this->router->get(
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
            actual: $this->router->routes()
        );
    }

    #[Test]
    public function there_are_no_routes_when_router_is_created(): void
    {
        $this->assertEmpty(
            actual: $this->router->routes()
        );
    }
}

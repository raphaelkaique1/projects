<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Router;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use Tests\DataProviders\RouterDataProvider;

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
            action: [RouterDataProvider::home()::class, 'index']
        );

        // Assert: then we assert route was registered
        $this->assertSame(
            expected: [
                'GET' => [
                    '/' => [RouterDataProvider::home()::class, 'index']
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
            action: [RouterDataProvider::home()::class, 'index']
        );

        // Assert: then we assert route was registered
        $this->assertSame(
            expected: [
                'GET' => [
                    '/' => [RouterDataProvider::home()::class, 'index']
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

    #[
        Test,
        DataProviderExternal(
            className: RouterDataProvider::class,
            methodName: 'routeNotFoundCases'
        )
    ]
    public function it_throws_route_not_found_exception(
        string $requestUri,
        string $requestMethod
    ): void {
        $this->router->get(
            route: '/',
            action: ['Home', 'index']
        );

        $this->expectException(
            exception: \App\Exceptions\RouteNotFoundException::class
        );

        $this->router->resolve(
            requestUri: $requestUri,
            requestMethod: $requestMethod
        );
    }

    #[
        Test,
        DataProviderExternal(
            className: RouterDataProvider::class,
            methodName: 'badMethodCallCases'
        )
    ]
    public function it_throws_bad_method_call_exception(
        string $requestUri,
        string $requestMethod
    ): void {
        $this->router->get(
            route: '/',
            action: [RouterDataProvider::home()::class, 'error']
        );

        $this->expectException(
            exception: \BadMethodCallException::class
        );

        $this->router->resolve(
            requestUri: $requestUri,
            requestMethod: $requestMethod
        );
    }

    #[Test]
    public function it_resolves_route_from_a_closure(): void
    {
        $this->router->get(
            route: '/',
            action: fn(): string => 'closure'
        );

        $this->assertSame(
            expected: 'closure',
            actual: $this->router->resolve(
                requestUri: '/',
                requestMethod: 'GET'
            )
        );
    }

    public function it_resolves_route_from_a_method(): void
    {
        $this->router->get(
            route: '/',
            action: [RouterDataProvider::home()::class, 'index']
        );

        $this->assertSame(
            expected: [RouterDataProvider::home()::class, 'index'],
            actual: $this->router->resolve(
                requestUri: '/',
                requestMethod: 'GET'
            )
        );
    }
}

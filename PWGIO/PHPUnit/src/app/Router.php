<?php

declare(strict_types = 1);

namespace App;

use App\Immutables\{
    HttpStatusCode,
    HttpRequestMethod
};

final class Router
{
    private array $routes = [];

    private function register(
        HttpRequestMethod $requestMethod,
        string $route,
        callable|array $action
    ): ?self {
        $this->routes[$requestMethod()][$route] = $action;

        return $this;
    }

    public function get(string $route, callable|array $action): ?self
    {
        return $this->register(
            requestMethod: HttpRequestMethod::GET,
            route: $route,
            action: $action
        );
    }

    public function routes(): array
    {
        return $this->routes;
    }

    public function resolve(string $requestUri, string $requestMethod): mixed
    {
        $route = \parse_url(
                url: $requestUri,
                component: PHP_URL_PATH
            ) ?? throw new \Uri\InvalidUriException(
                ...HttpStatusCode::BAD_REQUEST->response(
                    'The server cannot or will not process the request due to something that is perceived to be a client error (e.g., malformed request syntax, invalid request message framing, or deceptive request routing).'
                )
            );

        $action = $this->routes[$requestMethod][$route]
            ?? throw new \App\Exceptions\RouteNotFoundException(
                ...HttpStatusCode::NOT_FOUND->response(
                    'The server cannot find the requested resource.'
                )
            );

        if (\is_callable(value: $action)) {
            return $action();
        }

        (
            !\is_array($action) ||
            2 !== \count($action) ||
            !\is_string($action[1])
        )
            && throw new \InvalidArgumentException(
                ...HttpStatusCode::NOT_ACCEPTABLE->response(
                    'This web server, after performing server-driven content negotiation, doesn\'t find any content that conforms to the criteria given by the user agent.'
                )
            );

        [$class, $method] = $action;

        (
            \is_string($class)
            && \class_exists($class)
        )
            ? $class = new $class()
            : throw new \LogicException(
                ...HttpStatusCode::NOT_ACCEPTABLE->response(
                    'This web server, after performing server-driven content negotiation, doesn\'t find any content that conforms to the criteria given by the user agent.'
                )
            );

        (
            !\is_object(value: $class)
            || !\method_exists(
                object_or_class: $class,
                method: $method
            )
            || !\is_callable(
                value: [$class, $method]
            )
        )
            && throw new \BadMethodCallException(
                ...HttpStatusCode::NOT_IMPLEMENTED->response(
                    'The request method is not supported by the server and cannot be handled.'
                )
            );

        return $class?->{$method}();
    }
}

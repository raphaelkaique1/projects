<?php

declare(strict_types=1);

namespace Tests\DataProviders;

final readonly class RouterDataProvider
{
    public static function routeNotFoundCases(): array
    {
        return [
            'unknown_route' => [
                'requestUri' => '/thisRouteDoesNotExists',
                'requestMethod' => (\App\Immutables\HttpRequestMethod::GET)()
            ]
        ];
    }

    public static function badMethodCallCases(): array
    {
        return [
            'unknown_method' => [
                'requestUri' => '/',
                'requestMethod' => (\App\Immutables\HttpRequestMethod::GET)()
            ]
        ];
    }
}
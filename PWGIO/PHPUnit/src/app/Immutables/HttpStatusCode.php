<?php

declare(strict_types=1);

namespace App\Immutables;

use App\Exceptions\HttpStatusCodeException;

enum HttpStatusCode: int
{
    case OK = 200;
    case BAD_REQUEST = 400;
    case NOT_FOUND = 404;
    case NOT_ALLOWED = 405;
    case NOT_ACCEPTABLE = 406;
    case INTERNAL_ERROR = 500;
    case NOT_IMPLEMENTED = 501;

    public function __call(
        string $name,
        array $arguments = []
    ): array {
        return match ($name) {
            'response' => [
                'code' => $this->value,
                'message' => $arguments[0] ?? null
            ],
            default => throw new HttpStatusCodeException(
                message: 'Invalid http response status code.'
            )
        };
    }
}

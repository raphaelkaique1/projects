<?php

declare(strict_types=1);

namespace App\Helpers;

use NoDiscard;

final readonly class Config
{
    private array $env;

    public function __construct()
    {
        $this->env = $_ENV;
    }

    #[NoDiscard()]
    public static function getEnv(string $var, string ...$vars): ?object
    {
        return (object) array_intersect_key(
            (new self())->env,
            array_flip(array: [$var, ...$vars])
        );
    }
}
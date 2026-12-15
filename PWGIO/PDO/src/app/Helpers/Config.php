<?php

declare(strict_types=1);

namespace App\Helpers;

use NoDiscard;

class Config
{
    private array $env;
    protected object $prop;

    private function __construct(?array $env = null)
    {
        $this->env = $env ?? $_ENV;
        $this->prop = (object) $this->env;
    }

    #[
        NoDiscard(message: 'The environment configuration result must be consumed.')
    ]
    public static function getEnv(string $var, string ...$vars): self
    {
        $env = (new self())->env;

        return new self(
            array_intersect_key(
                $env,
                array_flip([$var, ...$vars])
            )
        );
    }
}
<?php

declare(strict_types=1);

namespace App;

abstract readonly class Model
{
    protected DB $db;

    public function __construct()
    {
        $this->db = Main::db();
    }
}
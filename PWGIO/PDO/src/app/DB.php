<?php

declare(strict_types=1);

namespace App;

use App\Helpers\{
    Config,
    DBConfig
};

class DB
{
    private \PDO $pdo;

    public function __construct(
        private Config $connectionParams,
        private ?array $connectionSettings = null
    ) {
        $dbConnection = new DBConfig(
            settings: $connectionParams,
            required: [
                'driver',
                'host',
                'port',
                'dbname',
                'username',
                'password'
            ]
        );

        $this->pdo = new \PDO(
            dsn: "{$dbConnection->driver}:host={$dbConnection->host};port={$dbConnection->port};dbname={$dbConnection->dbname}",
            username: $dbConnection->username,
            password: $dbConnection->password,
            options: $connectionSettings ?? [
                \PDO::ATTR_EMULATE_PREPARES => false,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ
            ]
        );
    }

    public function __call(string $name, array $arguments)
    {
        return $this->pdo->{$name}(...$arguments);
    }
}
<?php

declare(strict_types=1);

namespace App;

use App\Enums\HttpStatusCode;
use App\Helpers\Config;

class Main
{
    private static \PDO $db;

    public function __construct(
        protected Router $router,
        protected array $request,
        protected Config $env
    ) {
        $envs = (
            new \ReflectionClass(
                objectOrClass: Config::class
            )
        )
            ->getProperty(name: 'prop')
            ->getValue(object: $env);

        foreach (
            [
                'driver',
                'host',
                'port',
                'dbname',
                'username',
                'password'
            ] as $element
        ) {
            foreach ($envs as $key => $value) {
                if (
                    str_contains(
                        haystack: strtolower(
                            string: str_replace(
                                search: '_',
                                replace: '',
                                subject: $key
                            )
                        ),
                        needle: $element
                    )
                ) {
                    $dbConnection[$element] = $value;
                }
            }
        }

        try {
            static::$db = new \PDO(
                dsn: "{$dbConnection['driver']}:host={$dbConnection['host']};port={$dbConnection['port']};dbname={$dbConnection['dbname']}",
                username: $dbConnection['username'],
                password: $dbConnection['password'],
                options: [
                    \PDO::ATTR_EMULATE_PREPARES => false,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ
                ]
            );
        } catch(\Throwable) {
            throw new \PDOException(
                ...(HttpStatusCode::INTERNAL_SERVER_ERROR)()
            );
        }
    }

    public static function db(): \PDO
    {
        return static::$db;
    }

    public function run(): void
    {
        try {
            $response = $this->router->resolve(
                requestUri: $this->request['URI'] ,
                requestMethod: $this->request['METHOD']
            ) and $code = (HttpStatusCode::OK)()['code'];
        } catch (\Throwable $error) {
            $response = View::render(
                view: 'error/404',
                params: ['error' => $error->getMessage()]
            ) and $code = (HttpStatusCode::NOT_FOUND)()['code'];
        }

        header(
            header: 'Content-Type: text/html',
            response_code: $code
        );

        echo $response;
    }
}
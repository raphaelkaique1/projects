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
                objectOrClass: $env::class
            )
        )
            ->getProperty(name: 'prop')
            ->getValue(object: $env);

        $envsNeeded = [
            'driver',
            'host',
            'port',
            'dbname',
            'username',
            'password'
        ];

        foreach ($envsNeeded as $element) {
            foreach ($envs as $key => $value) {
                $normalizedKey = strtolower(
                    string: str_replace(
                        search: '_',
                        replace: '',
                        subject: $key
                    )
                );
                $normalizedElement = strtolower(string: $element);

                if (
                    str_contains(
                        haystack: $normalizedKey,
                        needle: $normalizedElement
                    )
                ) {
                    $dbConnection[$normalizedElement] = $value;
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
        } catch(\Throwable $e) {
            throw new \PDOException(
                message: $e->getMessage()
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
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

        $dbConnection = array_map(
            array: $envsNeeded,
            callback: function (string $element) use($envs) {
                $setEnv = [];

                foreach ($envs as $key => $value) {
                    $key = preg_replace(
                        pattern: '/_/',
                        replacement: '',
                        subject: $key
                    );

                    !preg_match(
                        pattern: "/{$element}/i",
                        subject: $key,
                        matches: $match
                    ) ?: $setEnv[
                        strtolower(string: $match[0])
                    ] = $value;
                }

                return $setEnv;
            }
        );

        echo '<pre>';
        var_dump($dbConnection);
        echo '</pre>';
        exit;

        $env = $this->env->prop; # extract with reflection all props to an array assoc (knowed keys)

        try {
            static::$db = new \PDO(
                dsn: "{$env->DB_DRIVER}:host={$env->DB_HOST};port={$env->DB_PORT};dbname={$env->DB_NAME}",
                username: $env->DB_USERNAME,
                password: $env->DB_PASSWORD,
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
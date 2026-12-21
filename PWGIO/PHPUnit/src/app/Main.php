<?php

declare(strict_types=1);

namespace App;

use App\Immutables\HttpStatusCode;
use App\Tools\Config;

class Main
{
    private static DB $db;

    public function __construct(
        protected Router $router,
        protected array $request,
        protected Config $envs
    ) {
        try {
            static::$db = new DB(connectionParams: $envs);
        } catch(\Throwable) {
            throw new \PDOException(
                ...HttpStatusCode::INTERNAL_ERROR->response(
                    'The server has encountered a situation it does not know how to handle.'
                )
            );
        }
    }

    public static function db(): DB
    {
        return static::$db;
    }

    public function run(): void
    {
        try {
            $response = $this->router->resolve(
                requestUri: $this->request['URI'] ,
                requestMethod: $this->request['METHOD']
            );
        } catch (\Throwable $error) {
            header(
                header: 'Content-Type: text/html; charset=utf-8',
                response_code: 404,
                replace: true
            );

            $response = View::render(
                view: 'error/404',
                params: ['error' => $error->getMessage()]
            );
        }

        echo $response;
    }
}
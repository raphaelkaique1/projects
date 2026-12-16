<?php

declare(strict_types=1);

namespace App;

use App\Enums\HttpStatusCode;
use App\Helpers\Config;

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
                ...(HttpStatusCode::INTERNAL_SERVER_ERROR)()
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
            $response = View::render(
                view: 'error/404',
                params: ['error' => $error->getMessage()]
            );
        }

        echo $response;
    }
}
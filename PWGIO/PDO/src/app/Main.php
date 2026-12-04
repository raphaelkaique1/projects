<?php

declare(strict_types=1);

namespace App;

use App\Enums\HttpStatusCode;

class Main
{
    public function __construct(
        protected Router $router
    ) {}

    public function run()
    {
        try {
            $response = $this->router->resolve(
                requestUri: $_SERVER['REQUEST_URI'],
                requestMethod: $_SERVER['REQUEST_METHOD']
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
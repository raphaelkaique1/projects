<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\View;
use App\Tools\SafeEncode;

class Home
{
    public function index(): View
    {
        $title = SafeEncode::html('HOME');

        header(
            header: 'Content-Type: text/html; charset=utf-8',
            response_code: 200,
            replace: true
        );

        return View::render(
            view: 'index',
            params: [
                'title' => <<<HTML
                    <h1>{$title}</h1>
                HTML
            ]
        );
    }
}

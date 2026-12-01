<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\View;
use PDOException;

class Home
{
    public function index(): View
    {
        try {
            $db = new \PDO(
                dsn: 'pgsql:host=db;port=5432;dbname=pdo_db',
                username: 'postgres',
                password: 'root',
                options: [
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ
                ]
            );

            $stmt = $db->query(
                query: 'SELECT * FROM users'
            )
            ->fetchAll();

            $users = '';

            foreach ($stmt as $user) {
                $users .= <<<HTML
                    <li>[{$user?->id}] {$user?->full_name}: {$user?->email}</li>
                HTML;
            }

            $list = <<<HTML
                <ul>
                    {$users}
                </ul>
            HTML;

            return View::render(
                view: 'index',
                params: ['alerts' => $list]
            );
        } catch(PDOException $error) {
            throw new PDOException(
                message: $error->getMessage(),
                code: $error->getCode()
            );
        }
    }
}

<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\{
    View,
    Helpers\Config
};

class Users
{

    public function all(): View
    {
        $env = Config::getEnv(...[
            'DB_DRIVER',
            'DB_HOST',
            'DB_PORT',
            'DB_NAME',
            'DB_USERNAME',
            'DB_PASSWORD'
        ]);

        try {
            $db = new \PDO(
                dsn: "{$env->DB_DRIVER}:host={$env->DB_HOST};port={$env->DB_PORT};dbname={$env->DB_NAME}",
                username: $env->DB_USERNAME,
                password: $env->DB_PASSWORD,
                options: [
                    \PDO::ATTR_EMULATE_PREPARES => false,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ
                ]
            );

            $stmt = $db->query(
                query: 'SELECT * FROM users ORDER BY full_name ASC'
            )
            ->fetchAll();
        } catch(\Throwable $error) {
            throw new \Exception(
                message: (string) $error->getMessage(),
                code: (int) $error->getCode()
            );
        }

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
            view: 'users/index',
            params: ['show' => $list]
        );
    }

    public function create(): View
    {
        return View::render(view: 'users/create');
    }

    public function store(): void
    {
        [
            'full_name' => $fullName,
            'email' => $email
        ] = $_POST;

        try {
            $db = new \PDO(
                dsn: 'pgsql:host=db;port=5432;dbname=pdo_db',
                username: 'postgres',
                password: 'root',
                options: [
                    \PDO::ATTR_EMULATE_PREPARES => false,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ
                ]
            );
        } catch(\PDOException $error) {
            throw new \PDOException(
                message: (string) $error->getMessage(),
                code: (int) $error->getCode()
            );
        }

        try {
            $db->beginTransaction();

            $createNewUserStmt = $db->prepare(
                query: 'INSERT INTO users (
                    full_name,
                    email,
                    is_active,
                    created_at 
                ) VALUES (
                    :full_name,
                    :email,
                    FALSE,
                    NOW()
                )'
            );

            $createNewUserStmt->execute([
                ':full_name' => (string) $fullName,
                ':email' => (string) $email
            ]);

            $db->commit();
        } catch (\Throwable $error) {
            $db->rollBack();

            throw new \PDOException(
                message: (string) $error->getMessage(),
                code: (int) $error->getCode()
            );
        }

        header(
            header: 'Location: /users',
            response_code: 201
        );
    }
}
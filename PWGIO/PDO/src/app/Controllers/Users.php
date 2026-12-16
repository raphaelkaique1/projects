<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\View;
use App\Models\User;
use App\Enums\HttpStatusCode;

class Users
{
    public function all(): View
    {
        $db = \App\Main::db();

        try {
            $stmt = $db->query(
                query: 'SELECT * FROM users ORDER BY full_name ASC'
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
                view: 'users/index',
                params: ['show' => $list]
            );
        } catch(\Throwable) {
            throw new \PDOException(
                ...(HttpStatusCode::INTERNAL_SERVER_ERROR)()
            );
        }
    }

    public function create(): View
    {
        return View::render(view: 'users/create');
    }

    public function store(): void
    {
        [
            'full_name' => $fullName,
            'email'     => $email,
            'is_active' => $isActive
        ] = $_POST;

        $db = \App\Main::db();

        try {
            $db->beginTransaction();

            $userModel = new User();
            $userId = $userModel->create(
                fullName: (string) $fullName,
                email: (string) $email,
                isActive: (bool) $isActive
            );

            $db->commit();
        } catch (\Throwable) {
            $db->rollBack();

            throw new \PDOException(
                ...(HttpStatusCode::INTERNAL_SERVER_ERROR)()
            );
        }

        header(
            header: 'Location: /users'
        );
    }
}
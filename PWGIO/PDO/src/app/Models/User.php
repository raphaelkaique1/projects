<?php

declare(strict_types=1);

namespace App\Models;

use App\Model;

readonly class User extends Model
{
    public function create(
        string $fullName,
        string $email,
        bool $isActive = true
    ): int {
        $createNewUserStmt = $this->db->prepare(
            query: 'INSERT INTO users (
                full_name,
                email,
                is_active
            ) VALUES (
                :full_name,
                :email,
                :is_active
            ) RETURNING id'
        );

        $createNewUserStmt->bindValue(':full_name', $fullName, \PDO::PARAM_STR);
        $createNewUserStmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $createNewUserStmt->bindValue(':is_active', $isActive, \PDO::PARAM_BOOL);

        $createNewUserStmt->execute();

        return (int) $createNewUserStmt->fetchColumn();
    }
}
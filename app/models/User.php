<?php
namespace App\Models;

use App\Core\Database;

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $sql = "SELECT u.id, u.full_name, u.email, u.password_hash, r.name AS role_name
                FROM users u JOIN roles r ON r.id = u.role_id
                WHERE u.email = ? AND u.is_active = 1 LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, string $email, string $password): int
    {
        $pdo = Database::connection();
        $role = $pdo->prepare("SELECT id FROM roles WHERE name = 'Bursary Clerk'");
        $role->execute();
        $roleId = $role->fetchColumn();

        $stmt = $pdo->prepare(
            "INSERT INTO users (role_id, full_name, email, password_hash)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $roleId,
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        ]);
        return (int)$pdo->lastInsertId();
    }
}

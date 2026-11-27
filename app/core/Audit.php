<?php
namespace App\Core;

/** Stores a simple history of important user actions. */
final class Audit
{
    public static function log(string $action, string $entity, ?int $id = null, string $details = ''): void
    {
        $user = Auth::user();
        $stmt = Database::connection()->prepare(
            'INSERT INTO audit_logs (user_id, action, entity_name, entity_id, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$user['id'] ?? null, $action, $entity, $id, $details, $_SERVER['REMOTE_ADDR'] ?? null]);
    }
}

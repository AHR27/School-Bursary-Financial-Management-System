<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Database;

/** Displays system activity to administrators only. */
final class AuditController
{
    public function index(): void
    {
        Auth::requireRole('Administrator');
        $rows=Database::connection()->query('SELECT a.*,u.full_name FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 200')->fetchAll();
        $pageTitle='Audit Trail'; require dirname(__DIR__).'/views/audit/index.php';
    }
}

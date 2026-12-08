<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/config/bootstrap.php';
require dirname(__DIR__) . '/app/controllers/AuthController.php';

use App\Core\Auth;
use App\Controllers\AuthController;
use App\Controllers\StudentController;
use App\Controllers\FinanceController;
use App\Controllers\DashboardController;
use App\Controllers\ReportController;
use App\Controllers\AuditController;
use App\Controllers\ReceiptController;

$page = $_GET['page'] ?? (Auth::check() ? 'dashboard' : 'login');
$financePages=['fees','payments','income','expenses','budgets','activities'];

try {
    switch ($page) {
        case 'login': (new AuthController())->login(); break;
        case 'register': (new AuthController())->register(); break;
        case 'logout': (new AuthController())->logout(); break;
        case 'dashboard': (new DashboardController())->index(); break;
        case 'reports': (new ReportController())->index(); break;
        case 'audit': (new AuditController())->index(); break;
        case 'receipt': (new ReceiptController())->show(); break;
        case 'students': (new StudentController())->index(); break;
        case 'student-create': (new StudentController())->create(); break;
        case 'student-delete': (new StudentController())->delete(); break;
        default:
            if(in_array($page,$financePages,true)) (new FinanceController())->handle($page);
            else { http_response_code(404); echo 'Page not found.'; }
    }
} catch (Throwable $e) {
    // Keep detailed errors in the server log, not in the browser.
    error_log((string)$e);
    http_response_code(500);
    echo 'An unexpected error occurred. Please try again later.';
}

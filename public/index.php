<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/app/config/bootstrap.php';

require_once dirname(__DIR__) . '/app/core/Database.php';
require_once dirname(__DIR__) . '/app/core/Auth.php';
require_once dirname(__DIR__) . '/app/core/Mailer.php';
require_once dirname(__DIR__) . '/app/core/Audit.php';
require_once dirname(__DIR__) . '/app/core/Helpers.php';

require_once dirname(__DIR__) . '/app/models/User.php';
require_once dirname(__DIR__) . '/app/models/Student.php';
require_once dirname(__DIR__) . '/app/models/Finance.php';

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/DashboardController.php';
require_once dirname(__DIR__) . '/app/controllers/StudentController.php';
require_once dirname(__DIR__) . '/app/controllers/FinanceController.php';
require_once dirname(__DIR__) . '/app/controllers/ReportController.php';
require_once dirname(__DIR__) . '/app/controllers/AuditController.php';
require_once dirname(__DIR__) . '/app/controllers/ReceiptController.php';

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

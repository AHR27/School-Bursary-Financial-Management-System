<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;

/** Calculates dashboard statistics in the controller, not in the HTML view. */
final class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();
        $pdo=Database::connection(); $user=Auth::user(); $id=(int)$user['id'];
        $admin=$user['role']==='Administrator';
        $sum=function(string $sql,array $params=[]) use($pdo): float { $q=$pdo->prepare($sql); $q->execute($params); return (float)$q->fetchColumn(); };
        $countSql='SELECT COUNT(*) FROM students WHERE is_active=1'.($admin?'':' AND created_by=?');
        $studentCount=(int)$sum($countSql,$admin?[]:[$id]);
        $fees=$sum('SELECT COALESCE(SUM(sf.amount),0) FROM student_fees sf JOIN students s ON s.id=sf.student_id'.($admin?'':' WHERE s.created_by=?'),$admin?[]:[$id]);
        $payments=$sum('SELECT COALESCE(SUM(p.amount),0) FROM payments p JOIN student_fees sf ON sf.id=p.student_fee_id JOIN students s ON s.id=sf.student_id'.($admin?'':' WHERE s.created_by=?'),$admin?[]:[$id]);
        $other=$sum('SELECT COALESCE(SUM(amount),0) FROM other_income'.($admin?'':' WHERE recorded_by=?'),$admin?[]:[$id]);
        $expenses=$sum('SELECT COALESCE(SUM(amount),0) FROM expenses'.($admin?'':' WHERE recorded_by=?'),$admin?[]:[$id]);
        $budget=$admin?$sum('SELECT COALESCE(SUM(approved_amount),0) FROM budgets'):0.0;
        $stats=['students'=>$studentCount,'fees'=>$fees,'payments'=>$payments,'outstanding'=>$fees-$payments,'other_income'=>$other,'income'=>$payments+$other,'expenses'=>$expenses,'net'=>($payments+$other)-$expenses,'budget'=>$budget,'variance'=>$budget-$expenses];
        $pageTitle='Dashboard';
        require dirname(__DIR__).'/views/dashboard/index.php';
    }
}

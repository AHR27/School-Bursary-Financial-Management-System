<?php
namespace App\Models;

use App\Core\Database;
use PDO;

/** Database operations for fees, payments, income, expenses, budgets and activities. */
final class Finance
{
    public static function rows(string $type, array $user, string $search = ''): array
    {
        $pdo = Database::connection();
        $owner = $user['role'] === 'Administrator' ? '' : match ($type) {
            'fees' => ' AND s.created_by = ?',
            'payments' => ' AND s.created_by = ?',
            'income' => ' AND oi.recorded_by = ?',
            'expenses' => ' AND ex.recorded_by = ?',
            'activities' => ' AND a.created_by = ?',
            'budgets' => '',
            default => ''
        };
        $sql = match ($type) {
            'fees' => "SELECT sf.id, CONCAT(s.first_name,' ',s.last_name) AS item, ft.fee_name AS detail, sf.amount, sf.due_date,
                COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.student_fee_id=sf.id),0) AS paid,
                sf.amount-COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.student_fee_id=sf.id),0) AS balance
                FROM student_fees sf JOIN students s ON s.id=sf.student_id JOIN fee_types ft ON ft.id=sf.fee_type_id WHERE 1=1{$owner}",
            'payments' => "SELECT p.id, CONCAT(s.first_name,' ',s.last_name) AS item, ft.fee_name AS detail, p.amount, p.payment_date, p.payment_method
                FROM payments p JOIN student_fees sf ON sf.id=p.student_fee_id JOIN students s ON s.id=sf.student_id JOIN fee_types ft ON ft.id=sf.fee_type_id WHERE 1=1{$owner}",
            'income' => "SELECT oi.id, oi.description AS item, ic.category_name AS detail, oi.amount, oi.received_date AS entry_date, oi.reference_number
                FROM other_income oi JOIN income_categories ic ON ic.id=oi.income_category_id WHERE 1=1{$owner}",
            'expenses' => "SELECT ex.id, ex.description AS item, ec.category_name AS detail, ex.amount, ex.expense_date AS entry_date, ex.supplier_name, ex.receipt_file
                FROM expenses ex JOIN expense_categories ec ON ec.id=ex.expense_category_id WHERE 1=1{$owner}",
            'budgets' => "SELECT b.id, b.budget_name AS item, COALESCE(d.department_name,'All departments') AS detail, b.approved_amount AS amount, ay.year_name
                FROM budgets b LEFT JOIN departments d ON d.id=b.department_id JOIN academic_years ay ON ay.id=b.academic_year_id WHERE 1=1",
            'activities' => "SELECT a.id, a.activity_name AS item, a.activity_date AS entry_date, a.description AS detail FROM activities a WHERE 1=1{$owner}",
            default => throw new \InvalidArgumentException('Unknown section')
        };
        $params = [];
        if ($owner !== '') $params[] = (int)$user['id'];
        if ($search !== '') {
            $sql .= match ($type) {
                'fees' => ' AND (s.first_name LIKE ? OR s.last_name LIKE ? OR ft.fee_name LIKE ?)',
                'payments' => ' AND (s.first_name LIKE ? OR s.last_name LIKE ? OR ft.fee_name LIKE ?)',
                'income' => ' AND (oi.description LIKE ? OR ic.category_name LIKE ?)',
                'expenses' => ' AND (ex.description LIKE ? OR ec.category_name LIKE ? OR ex.supplier_name LIKE ?)',
                'budgets' => ' AND (b.budget_name LIKE ? OR d.department_name LIKE ?)',
                'activities' => ' AND (a.activity_name LIKE ? OR a.description LIKE ?)',
            };
            $count = match ($type) { 'fees','payments','expenses' => 3, default => 2 };
            for ($i=0; $i<$count; $i++) $params[] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY 1 DESC LIMIT 200';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function options(array $user): array
    {
        $pdo = Database::connection();
        $queries = [
            'students' => 'SELECT id, CONCAT(student_number, " - ", first_name, " ", last_name) label FROM students WHERE is_active=1 ORDER BY last_name',
            'fee_types' => 'SELECT id, fee_name label FROM fee_types ORDER BY fee_name',
            'years' => 'SELECT id, year_name label FROM academic_years ORDER BY year_name DESC',
            'fees' => 'SELECT sf.id, CONCAT(s.student_number, " - ", s.first_name, " ", s.last_name, " / ", ft.fee_name, " / Balance: $", FORMAT(sf.amount-COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.student_fee_id=sf.id),0),2)) label FROM student_fees sf JOIN students s ON s.id=sf.student_id JOIN fee_types ft ON ft.id=sf.fee_type_id WHERE 1=1 ORDER BY s.last_name',
            'income_categories' => 'SELECT id, category_name label FROM income_categories ORDER BY category_name',
            'expense_categories' => 'SELECT id, category_name label FROM expense_categories ORDER BY category_name',
            'departments' => 'SELECT id, department_name label FROM departments ORDER BY department_name',
            'activities' => 'SELECT id, activity_name label FROM activities WHERE 1=1 ORDER BY activity_name'
        ];
        $out=[];
        foreach ($queries as $key=>$sql) {
            // A clerk only sees students and fee assignments that they own.
            if ($user['role'] !== 'Administrator' && $key === 'students') {
                $stmt=$pdo->prepare(str_replace('WHERE is_active=1','WHERE is_active=1 AND created_by=?',$sql));
                $stmt->execute([(int)$user['id']]); $out[$key]=$stmt->fetchAll();
            } elseif ($user['role'] !== 'Administrator' && $key === 'fees') {
                $stmt=$pdo->prepare(str_replace('WHERE 1=1','WHERE s.created_by=?',$sql));
                $stmt->execute([(int)$user['id']]); $out[$key]=$stmt->fetchAll();
            } elseif ($user['role'] !== 'Administrator' && $key === 'activities') {
                $stmt=$pdo->prepare(str_replace('WHERE 1=1','WHERE created_by=?',$sql));
                $stmt->execute([(int)$user['id']]); $out[$key]=$stmt->fetchAll();
            } else { $out[$key]=$pdo->query($sql)->fetchAll(); }
        }
        return $out;
    }

    public static function create(string $type, array $data, int $userId): int
    {
        $pdo=Database::connection();
        $map = [
            'fees'=>['student_fees',['student_id','fee_type_id','academic_year_id','amount','due_date','created_by']],
            'payments'=>['payments',['student_fee_id','amount','payment_date','payment_method','reference_number','received_by']],
            'income'=>['other_income',['income_category_id','description','amount','received_date','reference_number','recorded_by']],
            'expenses'=>['expenses',['expense_category_id','department_id','activity_id','description','amount','expense_date','supplier_name','receipt_reference','receipt_file','recorded_by']],
            'budgets'=>['budgets',['department_id','expense_category_id','academic_year_id','budget_name','approved_amount','approved_by']],
            'activities'=>['activities',['activity_name','activity_date','description','created_by']]
        ];
        if (!isset($map[$type])) throw new \InvalidArgumentException('Unknown section');
        [$table,$columns]=$map[$type];
        $ownerField=match($type){'fees'=>'created_by','payments'=>'received_by','income'=>'recorded_by','expenses'=>'recorded_by','activities'=>'created_by','budgets'=>'approved_by'};
        $data[$ownerField]=$userId;
        $values=[]; foreach($columns as $col) $values[]=$data[$col] ?? null;
        $sql='INSERT INTO '.$table.' ('.implode(',',$columns).') VALUES ('.implode(',',array_fill(0,count($columns),'?')).')';
        $stmt=$pdo->prepare($sql); $stmt->execute($values);
        return (int)$pdo->lastInsertId();
    }

    /** Check that a regular clerk owns the requested record. */
    public static function owns(string $type, int $id, array $user): bool
    {
        if ($user['role']==='Administrator') return true;
        if ($type==='budgets') return false;
        $sql=match($type){
            'fees'=>'SELECT COUNT(*) FROM student_fees sf JOIN students s ON s.id=sf.student_id WHERE sf.id=? AND s.created_by=?',
            'payments'=>'SELECT COUNT(*) FROM payments p JOIN student_fees sf ON sf.id=p.student_fee_id JOIN students s ON s.id=sf.student_id WHERE p.id=? AND s.created_by=?',
            'income'=>'SELECT COUNT(*) FROM other_income WHERE id=? AND recorded_by=?',
            'expenses'=>'SELECT COUNT(*) FROM expenses WHERE id=? AND recorded_by=?',
            'activities'=>'SELECT COUNT(*) FROM activities WHERE id=? AND created_by=?',
            'budgets'=>'SELECT 1',
            default=>'SELECT 0'
        };
        $stmt=Database::connection()->prepare($sql); $stmt->execute([$id,(int)$user['id']]);
        return (bool)$stmt->fetchColumn();
    }

    public static function find(string $type, int $id): ?array
    {
        $table=match($type){'fees'=>'student_fees','payments'=>'payments','income'=>'other_income','expenses'=>'expenses','activities'=>'activities','budgets'=>'budgets',default=>throw new \InvalidArgumentException('Unknown section')};
        $stmt=Database::connection()->prepare("SELECT * FROM {$table} WHERE id=?");
        $stmt->execute([$id]); return $stmt->fetch() ?: null;
    }

    /** Update a record after the controller has checked ownership. */
    public static function update(string $type, int $id, array $data): void
    {
        $map = [
            'fees'=>['student_fees',['student_id','fee_type_id','academic_year_id','amount','due_date']],
            'payments'=>['payments',['student_fee_id','amount','payment_date','payment_method','reference_number']],
            'income'=>['other_income',['income_category_id','description','amount','received_date','reference_number']],
            'expenses'=>['expenses',['expense_category_id','department_id','activity_id','description','amount','expense_date','supplier_name','receipt_reference','receipt_file']],
            'activities'=>['activities',['activity_name','activity_date','description']],
            'budgets'=>['budgets',['department_id','expense_category_id','academic_year_id','budget_name','approved_amount']]
        ];
        if (!isset($map[$type])) throw new \InvalidArgumentException('This record cannot be edited');
        [$table,$columns]=$map[$type];
        $sets=[]; $values=[];
        foreach($columns as $column){ $sets[]=$column.'=?'; $values[]=$data[$column] ?? null; }
        $values[]=$id;
        $stmt=Database::connection()->prepare('UPDATE '.$table.' SET '.implode(',',$sets).' WHERE id=?');
        $stmt->execute($values);
    }

    public static function delete(string $type,int $id): void
    {
        $table=match($type){'fees'=>'student_fees','payments'=>'payments','income'=>'other_income','expenses'=>'expenses','activities'=>'activities','budgets'=>'budgets',default=>throw new \InvalidArgumentException('This record cannot be deleted')};
        $stmt=Database::connection()->prepare("DELETE FROM {$table} WHERE id=?"); $stmt->execute([$id]);
    }

    public static function getFinancialSummary(): array
{
    $pdo = \App\Core\Database::connection();
    
    // Calculate total fees assigned
    $fees = $pdo->query("SELECT SUM(amount) FROM student_fees")->fetchColumn() ?: 0;
    
    // Calculate total payments received
    $payments = $pdo->query("SELECT SUM(amount) FROM payments")->fetchColumn() ?: 0;
    
    // Calculate total expenses
    $expenses = $pdo->query("SELECT SUM(amount) FROM expenses")->fetchColumn() ?: 0;

    return [
        'total_fees' => $fees,
        'total_payments' => $payments,
        'total_expenses' => $expenses,
        'outstanding' => $fees - $payments
    ];
}
}

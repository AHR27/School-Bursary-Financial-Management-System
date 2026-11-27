<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Audit;
use App\Core\Database;
use App\Core\Mailer;
use App\Models\Finance;

/** One small controller handles the financial sections using a safe field whitelist. */
final class FinanceController
{
    private array $sections = [
        'fees' => ['title'=>'Student Fees','fields'=>[
            'student_id'=>['Student','select','students'],'fee_type_id'=>['Fee type','select','fee_types'],
            'academic_year_id'=>['Academic year','select','years'],'amount'=>['Amount (JMD)','number'], 'due_date'=>['Due date','date']]],
        'payments' => ['title'=>'Fee Payments','fields'=>[
            'student_fee_id'=>['Student fee','select','fees'],'amount'=>['Payment amount (JMD)','number'],
            'payment_date'=>['Payment date','date'],'payment_method'=>['Payment method','select_values',['Cash','Bank Transfer','Card','Cheque','Other']],
            'reference_number'=>['Reference number','text']]],
        'income' => ['title'=>'Other Income','fields'=>[
            'income_category_id'=>['Income category','select','income_categories'],'description'=>['Description','text'],
            'amount'=>['Amount (JMD)','number'],'received_date'=>['Date received','date'],'reference_number'=>['Reference number','text']]],
        'expenses' => ['title'=>'Expenses','fields'=>[
            'expense_category_id'=>['Expense category','select','expense_categories'],'department_id'=>['Department','select','departments'],
            'activity_id'=>['Related activity (optional)','select','activities'],'description'=>['Description','text'],
            'amount'=>['Amount (JMD)','number'],'expense_date'=>['Expense date','date'],'supplier_name'=>['Supplier','text'],
            'receipt_reference'=>['Receipt reference','text'],'receipt_upload'=>['Receipt file (optional)','file']]],
        'budgets' => ['title'=>'Budgets','admin'=>true,'fields'=>[
            'department_id'=>['Department (optional)','select','departments'],'expense_category_id'=>['Expense category (optional)','select','expense_categories'],
            'academic_year_id'=>['Academic year','select','years'],'budget_name'=>['Budget name','text'],'approved_amount'=>['Approved amount (JMD)','number']]],
        'activities' => ['title'=>'Activities','fields'=>[
            'activity_name'=>['Activity name','text'],'activity_date'=>['Activity date','date'],'description'=>['Description','textarea']]]
    ];

    public function handle(string $type): void
    {
        Auth::requireLogin();
        if (!isset($this->sections[$type])) { http_response_code(404); exit('Section not found.'); }
        $section=$this->sections[$type];
        if (($section['admin'] ?? false) && Auth::user()['role']!=='Administrator') { http_response_code(403); exit('Administrator access required.'); }
        $pdo=Database::connection();

        if ($_SERVER['REQUEST_METHOD']==='POST') {
            \verify_csrf();
            $action=$_POST['action'] ?? 'create';
            if(!in_array($action,['create','update','delete'],true)) { http_response_code(400); exit('Invalid action.'); }
            $id=(int)($_POST['id'] ?? 0);
            if ($action==='delete') {
                if (!$id || !Finance::owns($type,$id,Auth::user())) { http_response_code(403); exit('Not authorized.'); }
                if($type==='fees') { $check=$pdo->prepare('SELECT COUNT(*) FROM payments WHERE student_fee_id=?'); $check->execute([$id]); if((int)$check->fetchColumn()>0) { \flash('warning','This fee has payments. Delete or correct its payment records first.'); \redirect('?page='.$type); } }
                if($type==='activities') { $check=$pdo->prepare('SELECT COUNT(*) FROM expenses WHERE activity_id=?'); $check->execute([$id]); if((int)$check->fetchColumn()>0) { \flash('warning','This activity is linked to expenses and cannot be deleted.'); \redirect('?page='.$type); } }
                Finance::delete($type,$id); Audit::log('DELETE',$type,$id);
                \flash('success','Record deleted.'); \redirect('?page='.$type);
            }
            $data=[]; $errors=[];
            foreach($section['fields'] as $key=>$definition){
                if ($definition[1]==='file') continue;
                $value=trim((string)($_POST[$key] ?? ''));
                if (in_array($key,['department_id','activity_id','reference_number','due_date','activity_date','description'],true) && $value==='') $value=null;
                $data[$key]=$value;
            }
            if (isset($data['amount']) && (!is_numeric($data['amount']) || (float)$data['amount']<=0)) $errors[]='Enter an amount greater than zero.';
            if (isset($data['approved_amount']) && (!is_numeric($data['approved_amount']) || (float)$data['approved_amount']<=0)) $errors[]='Enter an approved budget greater than zero.';
            // Server-side required-field rules. Browser validation is not enough.
            $requiredByType=[
                'fees'=>['student_id','fee_type_id','academic_year_id','amount'],
                'payments'=>['student_fee_id','amount','payment_date','payment_method'],
                'income'=>['income_category_id','description','amount','received_date'],
                'expenses'=>['expense_category_id','description','amount','expense_date'],
                'budgets'=>['academic_year_id','budget_name','approved_amount'],
                'activities'=>['activity_name']
            ];
            foreach($requiredByType[$type] as $required){
                if (!isset($data[$required]) || $data[$required]==='') $errors[]='Complete all required fields.';
            }
            // Validate date values before sending them to MySQL.
            foreach(['due_date','payment_date','received_date','expense_date','activity_date'] as $dateField){
                if(!empty($data[$dateField])) {
                    $date=\DateTimeImmutable::createFromFormat('!Y-m-d',(string)$data[$dateField]);
                    if(!$date || $date->format('Y-m-d')!==$data[$dateField]) $errors[]='Enter valid dates.';
                }
            }
            if ($type==='fees' && !$errors && Auth::user()['role']!=='Administrator') {
                $q=$pdo->prepare('SELECT COUNT(*) FROM students WHERE id=? AND created_by=? AND is_active=1'); $q->execute([(int)$data['student_id'],(int)Auth::user()['id']]);
                if(!(int)$q->fetchColumn()) $errors[]='You may assign fees only to students you manage.';
            }
            if ($type==='fees' && !$errors && $action==='update') {
                $paid=$pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE student_fee_id=?'); $paid->execute([$id]);
                if((float)$data['amount'] < (float)$paid->fetchColumn()) $errors[]='The assigned fee cannot be lower than payments already received.';
            }
            if ($type==='payments' && !in_array($data['payment_method'] ?? '', ['Cash','Bank Transfer','Card','Cheque','Other'], true)) $errors[]='Choose a valid payment method.';
            if ($type==='payments' && !$errors) {
                $q=$pdo->prepare('SELECT sf.amount-COALESCE(SUM(p.amount),0) remaining FROM student_fees sf LEFT JOIN payments p ON p.student_fee_id=sf.id AND p.id<>? WHERE sf.id=? GROUP BY sf.id');
                $q->execute([(int)($_POST['id']??0),(int)$data['student_fee_id']]);
                if(Auth::user()['role']!=='Administrator'){ $check=$pdo->prepare('SELECT COUNT(*) FROM student_fees sf JOIN students s ON s.id=sf.student_id WHERE sf.id=? AND s.created_by=?'); $check->execute([(int)$data['student_fee_id'],(int)Auth::user()['id']]); if(!(int)$check->fetchColumn()) $errors[]='You may record payments only for students you manage.'; } $remaining=$q->fetchColumn();
                if ($remaining===false || (float)$data['amount']>(float)$remaining) $errors[]='Payment cannot exceed the outstanding fee balance.';
            }
            if ($type==='expenses' && !$errors && Auth::user()['role']!=='Administrator' && !empty($data['activity_id'])) { $check=$pdo->prepare('SELECT COUNT(*) FROM activities WHERE id=? AND created_by=?'); $check->execute([(int)$data['activity_id'],(int)Auth::user()['id']]); if(!(int)$check->fetchColumn()) $errors[]='You may link only activities you manage.'; }
            if ($type==='expenses' && $action==='update' && empty($_FILES['receipt_upload']['name'])) { $old=Finance::find($type,$id); $data['receipt_file']=$old['receipt_file'] ?? null; }
            if ($type==='expenses' && isset($_FILES['receipt_upload']) && $_FILES['receipt_upload']['error']!==UPLOAD_ERR_NO_FILE) {
                $file=$_FILES['receipt_upload'];
                $allowed=['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'];
                $mime=($file['error']===UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) ? (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : '';
                if ($file['error']!==UPLOAD_ERR_OK || $file['size']>2*1024*1024 || !isset($allowed[$mime])) $errors[]='Receipt must be a PDF, JPG or PNG no larger than 2 MB.';
                else {
                    $folder=dirname(__DIR__,2).'/storage/receipts'; if(!is_dir($folder)) mkdir($folder,0750,true);
                    $filename=bin2hex(random_bytes(16)).'.'.$allowed[$mime];
                    if(move_uploaded_file($file['tmp_name'],$folder.'/'.$filename)) $data['receipt_file']=$filename;
                    else $errors[]='The receipt could not be saved.';
                }
            }
            if ($errors) { \remember_input($_POST); \flash('danger',implode(' ',$errors)); \redirect('?page='.$type.($action==='update'&&$id?'&edit='.$id:'')); }
            try {
                if ($action==='update') {
                    if (!$id || !Finance::owns($type,$id,Auth::user())) { http_response_code(403); exit('Not authorized.'); }
                    Finance::update($type,$id,$data); Audit::log('UPDATE',$type,$id);
                    \flash('success','Record updated.');
                } else {
                    $newId=Finance::create($type,$data,(int)Auth::user()['id']); Audit::log('CREATE',$type,$newId);
                    if ($type==='payments') {
                        $q=$pdo->prepare('SELECT u.email,u.full_name,s.first_name,s.last_name,p.amount,p.payment_date FROM payments p JOIN student_fees sf ON sf.id=p.student_fee_id JOIN students s ON s.id=sf.student_id JOIN users u ON u.id=s.created_by WHERE p.id=?');
                        $q->execute([$newId]); $info=$q->fetch();
                        if($info) Mailer::send($info['email'],$info['full_name'],'SBFMS payment recorded','A payment of JMD '.number_format((float)$info['amount'],2).' was recorded for '.$info['first_name'].' '.$info['last_name'].' on '.$info['payment_date'].'.');
                    }
                    \flash('success','Record saved successfully.');
                }
            } catch (\Throwable $e) { error_log((string)$e); \remember_input($_POST); \flash('danger','The record could not be saved. Check the selected values and try again.'); }
            \redirect('?page='.$type.($action==='update'&&$id?'&edit='.$id:''));
        }

        $search=trim($_GET['q'] ?? '');
        $rows=Finance::rows($type,Auth::user(),$search);
        $options=Finance::options(Auth::user());
        $oldInput=\old_input();
        $editRecord=null;
        if (isset($_GET['edit'])) { $editId=(int)$_GET['edit']; if ($editId && Finance::owns($type,$editId,Auth::user())) $editRecord=Finance::find($type,$editId); }
        $pageTitle=$section['title'];
        require dirname(__DIR__).'/views/finance/index.php';
    }
}

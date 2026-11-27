<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Models\Finance;

/** Serves uploaded receipts only after checking the current user's permissions. */
final class ReceiptController
{
    public function show(): void
    {
        Auth::requireLogin(); $id=(int)($_GET['id']??0);
        if(!$id || !Finance::owns('expenses',$id,Auth::user())) { http_response_code(403); exit('Not authorized.'); }
        $record=Finance::find('expenses',$id); $name=$record['receipt_file']??'';
        if($name==='' || basename($name)!==$name) { http_response_code(404); exit('Receipt not found.'); }
        $path=dirname(__DIR__,2).'/storage/receipts/'.$name;
        if(!is_file($path)){ http_response_code(404); exit('Receipt not found.'); }
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if(!in_array($mime,['application/pdf','image/jpeg','image/png'],true)){ http_response_code(415); exit('Unsupported file.'); }
        header('Content-Type: '.$mime); header('Content-Length: '.filesize($path)); header('Content-Disposition: attachment; filename="receipt-'.$id.'"');
        readfile($path); exit;
    }
}

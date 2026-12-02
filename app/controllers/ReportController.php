<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Finance;

final class ReportController
{
    public function index(): void
    {
        // Only logged-in users can see reports
        Auth::requireLogin(); 
        
        // Fetch the data from the Model
        $summary = Finance::getFinancialSummary();
        
        // Load the View
        $pageTitle = "Financial Reports";
        require dirname(__DIR__) . '/views/reports/index.php';
    }
}
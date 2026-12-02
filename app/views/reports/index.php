<?php require dirname(__DIR__).'/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 mb-0"><?= e($pageTitle) ?></h1>
    <button class="btn btn-primary" onclick="window.print()">Print Report</button>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title mb-4">Financial Summary</h5>
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th style="width: 50%;">Total Fees Assessed</th>
                    <td class="text-end">JMD $<?= number_format($summary['total_fees'], 2) ?></td>
                </tr>
                <tr>
                    <th>Total Payments Received</th>
                    <td class="text-end text-success">JMD $<?= number_format($summary['total_payments'], 2) ?></td>
                </tr>
                <tr>
                    <th>Total Outstanding Balance</th>
                    <td class="text-end text-danger">JMD $<?= number_format($summary['outstanding'], 2) ?></td>
                </tr>
                <tr>
                    <th>Total Expenses</th>
                    <td class="text-end text-danger">JMD $<?= number_format($summary['total_expenses'], 2) ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require dirname(__DIR__).'/layouts/footer.php'; ?>

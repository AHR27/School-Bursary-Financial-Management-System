# SBFMS Entity Relationship Diagram

```mermaid
erDiagram
    ROLES ||--o{ USERS : assigns
    USERS ||--o{ STUDENTS : creates
    USERS ||--o{ STUDENT_FEES : records
    USERS ||--o{ PAYMENTS : receives
    USERS ||--o{ OTHER_INCOME : records
    USERS ||--o{ ACTIVITIES : creates
    USERS ||--o{ EXPENSES : records
    USERS ||--o{ BUDGETS : approves
    USERS o|--o{ AUDIT_LOGS : generates
    GRADES o|--o{ STUDENTS : classifies
    CLASSES o|--o{ STUDENTS : groups
    ACADEMIC_YEARS o|--o{ STUDENTS : enrolls
    STUDENTS ||--o{ STUDENT_FEES : assigned
    FEE_TYPES ||--o{ STUDENT_FEES : defines
    ACADEMIC_YEARS ||--o{ STUDENT_FEES : applies_to
    STUDENT_FEES ||--o{ PAYMENTS : receives
    INCOME_CATEGORIES ||--o{ OTHER_INCOME : categorizes
    DEPARTMENTS o|--o{ EXPENSES : incurs
    EXPENSE_CATEGORIES ||--o{ EXPENSES : classifies
    ACTIVITIES o|--o{ EXPENSES : relates_to
    DEPARTMENTS o|--o{ BUDGETS : allocated_to
    EXPENSE_CATEGORIES o|--o{ BUDGETS : allocated_for
    ACADEMIC_YEARS ||--o{ BUDGETS : applies_to
```

## Main entities

- `roles`, `users`: application accounts and access levels.
- `students`, `grades`, `classes`, `academic_years`: student and school-year details.
- `fee_types`, `student_fees`, `payments`: assigned charges and the payments made against them.
- `income_categories`, `other_income`: non-fee income.
- `departments`, `expense_categories`, `activities`, `expenses`: school spending and activities.
- `budgets`: approved allocations for an academic year, optionally associated with a department and expense category.
- `audit_logs`: important user actions.

`expenses.receipt_file` stores a server-generated filename for an uploaded receipt. The file itself is stored outside the public web root.

## Financial calculations

- Outstanding fee = assigned fee amount − sum of payments for that fee.
- Total income = student fee payments + other income.
- Net financial position = total income − total expenses.
- Budget variance (dashboard total) = approved budget total − total recorded expenses.

The system does not create duplicate income rows for student fee payments. The `payments` table is the source for student fee income.

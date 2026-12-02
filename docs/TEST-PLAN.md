# Test Plan - School Bursary Financial Management System

## Authentication
- [x] User can register with a valid email and password.
- [x] Registration triggers a Welcome Email (Verified in Mailtrap).
- [x] User can log in.
- [x] User can log out.

## Financials & CRUD
- [x] User can add a new Student.
- [x] Search bar successfully filters student records.
- [x] User can create a Student Fee record.
- [x] User can record a Payment against a Fee.
- [x] Recording a payment triggers an Email Receipt (Verified in Mailtrap).

## Security
- [x] CSRF tokens are present on forms.
- [x] Admin vs. Regular user roles are enforced.

## File Uploads
- [x] User can upload a PDF/JPG receipt for an expense.
- [x] System rejects invalid file types (only allows PDF, JPG, PNG).
- [x] System rejects files larger than 2MB.
- [x] Authorized users can securely download the receipt via the "Receipt" button.

## Enhancements
- [x] **Enhancement 1 (Search & Filter):** Verified searching across Students and Financial records.
- [x] **Enhancement 2 (PDF Output / Reporting):** Successfully generated a Financial Summary Report and tested the "Print to PDF"
      functionality.
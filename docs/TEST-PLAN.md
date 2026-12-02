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
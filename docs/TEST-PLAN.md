# Test Plan - School Bursary Financial Management System

## 1. User Authentication
- [x] User can register with a valid email and password.
- [x] System rejects invalid emails or weak passwords (server-side validation).
- [x] Registration triggers a Welcome Email (Verified via Mailtrap).
- [x] User can log in with correct credentials.
- [x] User cannot log in with incorrect credentials (shows error message).
- [x] User can log out and session is destroyed safely.

## 2. Role-Based Access Control (Authorization)
- [x] Regular user (Clerk) can only see their own applications and records.
- [x] Regular user cannot access admin routes (e.g., Budgets, Audit Trail).
- [x] Admin can log in and see all applications and records.
- [x] Admin can manage records created by other users.
- [x] Server-side ownership checks prevent users from manually typing a URL to edit/delete another user's data.

## 3. Student Management (CRUD)
- [x] User can create a new student.
- [x] Server-side validation works (e.g., required fields trigger errors).
- [x] User can view the list of active students.
- [x] User can edit a student's details.
- [x] User can deactivate (soft delete) a student.
- [x] **Dynamic Form:** Selecting a Grade (e.g., Grade 7) dynamically filters the Class dropdown to only show classes associated with that grade (e.g., 7A, 7B).

## 4. Financial Management & Enhancements
- [x] User can assign fees to a student.
- [x] User can record payments against an assigned fee.
- [x] Recording a payment triggers an Email Receipt (Verified via Mailtrap).
- [x] User can record other income and expenses.
- [x] **Enhancement 1 (Search & Filtering):** Live searching works on the Student, Fees, and Payments tables.
- [x] **Enhancement 2 (Dashboard Stats / PDF Output):** The dashboard accurately calculates outstanding balances. The new Reports page generates a summary that can be saved as a PDF.

## 5. Security & File Uploads
- [x] CSRF tokens are present on all state-changing forms (POST).
- [x] Passwords are securely hashed using `password_hash()`.
- [x] Output is escaped using `htmlspecialchars()` to prevent XSS.
- [x] User can upload a PDF/JPG receipt for an expense.
- [x] System rejects invalid file types (only allows PDF, JPG, PNG).
- [x] System rejects files larger than 2MB.
- [x] Authorized users can securely download the receipt via the "Receipt" button. Unauthorized users are blocked.

## 6. Deployment & Environment
- [x] Application runs successfully in a Docker environment.
- [x] Database credentials and SMTP credentials are stored in the `.env` file (not in the repository).
- [ ] Application is deployed to a live server over HTTPS. *(In Progress)*
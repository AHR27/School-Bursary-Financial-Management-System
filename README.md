School Bursary Financial Management System (SBFMS)
A database-driven web application designed to streamline financial management for educational institutions. This system allows bursary clerks and administrators to manage student records, assign fees, record payments and expenses, generate receipts, and track the overall financial health of the school.

Technologies Used:
Frontend: HTML5, CSS3, Bootstrap 5, JavaScript

Backend: PHP 8.2 (Simple MVC Architecture)

Database: MySQL 8.4 (accessed via PDO)

Server: Nginx (via Docker)

Email: PHPMailer (via authenticated SMTP)

Environment: Docker & Docker Compose

Version Control: Git & GitHub

Core Features & Enhancements:
Authentication & Authorization: Secure login with hashed passwords. Role-based access control (Administrator vs. Bursary Clerk).

Student Management: Full CRUD (Create, Read, Update, Delete) for student records.

Financial Management: Assign fees, record payments, track other income, and log expenses.

File Uploads: Secure attachment of PDF/JPG/PNG receipts for expenses (validated by MIME type and size).

Email Notifications: Automated emails sent upon user registration and when a payment is recorded.

Enhancement 1: Search & Filtering: Live searching and filtering across student and financial records.

Enhancement 2: Dashboard Statistics: A dynamic dashboard calculating total fees, outstanding balances, and net financial position.

Prerequisites:
To run this project locally, you must have the following installed:
-Docker Desktop (Ensure WSL 2 is enabled if on Windows)
-Git
-Visual Studio Code

Local Setup Instructions (Docker)
Clone the repository:

bash
git clone https://github.com/SadikPavel/School-Bursary-Financial-Management-System.git
cd School-Bursary-Financial-Management-System

Create the Environment File:
Copy the template file to create your local .env file:

bash
cp .env.template .env
(Open the .env file and configure your database and SMTP credentials. Ensure SMTP_FROM_NAME is wrapped in quotes).

Build and Start the Containers:

bash
docker compose up -d --build

Access the Application:

Open your browser and navigate to: http://localhost:8080

The database will automatically initialize with the schema and demo data from database/sbfms.sql.

Access the Database (Optional):
If you need to view the database directly (e.g., using DBeaver or MySQL Workbench), connect using:

Host: 127.0.0.1

Port: 3311

User: sbfms_user

Password: (The password you set in your .env file)

Live Application:
You can access the live application here: [https://your-app.up.railway.app](https://your-app.up.railway.app)

Demonstration Accounts
Use the following credentials to test the system:

Administrator:

Email: Powell-Smith@gmail.com 

Password: Tester@123

Bursary Clerk (Regular User):

Email: aferguson123@gmail.com

Password: Letm3loveyou!

(Alternatively, you can register a new account directly on the login page).

Documentation:
ERD & SQL: Found in the /database folder.

Test Plan: Found in /docs/TEST-PLAN.md.

AI Declaration: Found in /docs/AI_DECLARATION.md.

Task & Contribution Record: Found in /docs/CONTRIBUTION.md.

Known Limitations:
The application is configured for a local development environment via Docker. For production deployment, SMTP credentials must be changed from the Mailtrap sandbox to a live mail service (e.g., SendGrid, AWS SES).

Receipt uploads are currently capped at 2MB for performance optimization.

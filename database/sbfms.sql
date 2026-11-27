CREATE DATABASE IF NOT EXISTS sbfms
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sbfms;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO roles (name) VALUES ('Administrator'), ('Bursary Clerk');

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE academic_years (
  id INT AUTO_INCREMENT PRIMARY KEY,
  year_name VARCHAR(20) NOT NULL UNIQUE,
  is_current TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE grades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  grade_name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_number VARCHAR(30) NOT NULL UNIQUE,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  grade_id INT NULL,
  class_id INT NULL,
  academic_year_id INT NULL,
  created_by INT NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_student_grade FOREIGN KEY (grade_id) REFERENCES grades(id),
  CONSTRAINT fk_student_class FOREIGN KEY (class_id) REFERENCES classes(id),
  CONSTRAINT fk_student_year FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
  CONSTRAINT fk_student_creator FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE fee_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fee_name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE student_fees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  fee_type_id INT NOT NULL,
  academic_year_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  due_date DATE NULL,
  created_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_student_fee_amount CHECK (amount > 0),
  CONSTRAINT fk_sf_student FOREIGN KEY (student_id) REFERENCES students(id),
  CONSTRAINT fk_sf_type FOREIGN KEY (fee_type_id) REFERENCES fee_types(id),
  CONSTRAINT fk_sf_year FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
  CONSTRAINT fk_sf_creator FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_fee_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  payment_date DATE NOT NULL,
  payment_method VARCHAR(40) NOT NULL,
  reference_number VARCHAR(80) NULL,
  received_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_payment_amount CHECK (amount > 0),
  CONSTRAINT fk_payment_fee FOREIGN KEY (student_fee_id) REFERENCES student_fees(id),
  CONSTRAINT fk_payment_user FOREIGN KEY (received_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE income_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE other_income (
  id INT AUTO_INCREMENT PRIMARY KEY,
  income_category_id INT NOT NULL,
  description VARCHAR(255) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  received_date DATE NOT NULL,
  reference_number VARCHAR(80) NULL,
  recorded_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_other_income_amount CHECK (amount > 0),
  CONSTRAINT fk_oi_category FOREIGN KEY (income_category_id) REFERENCES income_categories(id),
  CONSTRAINT fk_oi_user FOREIGN KEY (recorded_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE expense_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  activity_name VARCHAR(120) NOT NULL,
  activity_date DATE NULL,
  description TEXT NULL,
  created_by INT NOT NULL,
  CONSTRAINT fk_activity_user FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  expense_category_id INT NOT NULL,
  department_id INT NULL,
  activity_id INT NULL,
  description VARCHAR(255) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  expense_date DATE NOT NULL,
  supplier_name VARCHAR(120) NULL,
  receipt_reference VARCHAR(80) NULL,
  receipt_file VARCHAR(255) NULL,
  recorded_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_expense_amount CHECK (amount > 0),
  CONSTRAINT fk_exp_category FOREIGN KEY (expense_category_id) REFERENCES expense_categories(id),
  CONSTRAINT fk_exp_department FOREIGN KEY (department_id) REFERENCES departments(id),
  CONSTRAINT fk_exp_activity FOREIGN KEY (activity_id) REFERENCES activities(id),
  CONSTRAINT fk_exp_user FOREIGN KEY (recorded_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE budgets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_id INT NULL,
  expense_category_id INT NULL,
  academic_year_id INT NOT NULL,
  budget_name VARCHAR(120) NOT NULL,
  approved_amount DECIMAL(12,2) NOT NULL,
  approved_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_budget_amount CHECK (approved_amount > 0),
  CONSTRAINT fk_budget_department FOREIGN KEY (department_id) REFERENCES departments(id),
  CONSTRAINT fk_budget_category FOREIGN KEY (expense_category_id) REFERENCES expense_categories(id),
  CONSTRAINT fk_budget_year FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
  CONSTRAINT fk_budget_user FOREIGN KEY (approved_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(100) NOT NULL,
  entity_name VARCHAR(80) NOT NULL,
  entity_id BIGINT NULL,
  details TEXT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO academic_years (year_name, is_current) VALUES ('2026/2027', 1);
INSERT INTO grades (grade_name) VALUES ('Grade 7'), ('Grade 8'), ('Grade 9'), ('Grade 10'), ('Grade 11'), ('Sixth Form');
INSERT INTO classes (class_name) VALUES ('7A'), ('7B'), ('8A'), ('8B'), ('9A'), ('10A'), ('11A');
INSERT INTO fee_types (fee_name, description) VALUES
('Tuition/School Fee', 'General school fee'),
('Resource Fee', 'Learning resources'),
('Activity Fee', 'School activities');
INSERT INTO income_categories (category_name) VALUES ('Donation'), ('Grant'), ('Fundraising'), ('Other');
INSERT INTO expense_categories (category_name) VALUES ('Utilities'), ('Maintenance'), ('Academic'), ('Administration'), ('Extracurricular');
INSERT INTO departments (department_name) VALUES ('Administration'), ('Science'), ('Mathematics'), ('Languages'), ('Physical Education');

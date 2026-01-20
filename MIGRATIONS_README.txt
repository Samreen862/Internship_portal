#!/usr/bin/env php
<?php

/**
 * Run All Migrations
 * 
 * Usage in terminal:
 * php spark migrate
 * 
 * To rollback:
 * php spark migrate:rollback
 */

// This file explains how to run migrations

echo "
╔════════════════════════════════════════════════════════════════╗
║              CODEIGNITER MIGRATION SETUP                       ║
╚════════════════════════════════════════════════════════════════╝

MIGRATIONS CREATED:
==================
✓ 2026-01-20-000001_CreateAdminTable.php
  - Creates 'admin' table with: id, name, email, password

✓ 2026-01-20-000002_CreateStudentsTable.php
  - Creates 'students' table with: id, name, email, password, status

✓ 2026-01-20-000003_CreateCompaniesTable.php
  - Creates 'companies' table with: id, name, email, password, description, status

✓ 2026-01-20-000004_CreateInternshipsTable.php
  - Creates 'internships' table with: id, company_id, title, description, etc.

✓ 2026-01-20-000005_CreateJobsTable.php
  - Creates 'jobs' table with: id, company_id, title, description, etc.

✓ 2026-01-20-000006_CreateApplicationsTable.php
  - Creates 'applications' table with: id, student_id, internship_id, job_id, status

✓ 2026-01-20-000007_CreateStudentProfilesTable.php
  - Creates 'student_profiles' table with: student details, education, experience, etc.

HOW TO RUN MIGRATIONS:
=====================

Option 1: Using Terminal
------------------------
Open terminal in project root and run:

  php spark migrate

This will create all tables in the database.

Option 2: Using Browser
-----------------------
Access the auto-migrate endpoint:

  http://localhost/internship_portal/migrate

Option 3: Manual SQL
-------------------
If needed, you can rollback all migrations:

  php spark migrate:rollback

Then run migrate again to start fresh.

DATABASE SCHEMA:
================

admin
├── id (INT, PK)
├── name (VARCHAR)
├── email (VARCHAR, UNIQUE)
└── password (VARCHAR)

students
├── id (INT, PK)
├── name (VARCHAR)
├── email (VARCHAR, UNIQUE)
├── password (TEXT)
└── status (VARCHAR, DEFAULT: 'active')

companies
├── id (INT, PK)
├── name (VARCHAR)
├── email (VARCHAR, UNIQUE)
├── password (TEXT)
├── description (TEXT)
└── status (VARCHAR, DEFAULT: 'active')

internships
├── id (INT, PK)
├── company_id (INT, FK)
├── title (VARCHAR)
├── description (TEXT)
├── requirements (TEXT)
├── location (VARCHAR)
├── duration (VARCHAR)
├── stipend (VARCHAR)
├── deadline (DATE)
└── status (VARCHAR, DEFAULT: 'active')

jobs
├── id (INT, PK)
├── company_id (INT, FK)
├── title (VARCHAR)
├── description (TEXT)
├── requirements (TEXT)
├── location (VARCHAR)
├── salary (VARCHAR)
├── deadline (DATE)
├── employment_type (VARCHAR)
└── status (VARCHAR, DEFAULT: 'active')

applications
├── id (INT, PK)
├── student_id (INT, FK)
├── internship_id (INT, FK)
├── job_id (INT, FK)
└── status (VARCHAR, DEFAULT: 'pending')

student_profiles
├── id (INT, PK)
├── student_id (INT, FK, UNIQUE)
├── about (TEXT)
├── education_institution (VARCHAR)
├── education_degree (VARCHAR)
├── education_field (VARCHAR)
├── education_start_year (INT)
├── education_end_year (INT)
├── experience_position (VARCHAR)
├── experience_company (VARCHAR)
├── experience_description (TEXT)
├── experience_start_year (INT)
├── experience_end_year (INT)
├── skills (TEXT)
├── address (VARCHAR)
├── phone (VARCHAR)
└── profile_picture (VARCHAR)

NEXT STEPS:
===========
1. Open terminal in your project root
2. Run: php spark migrate
3. All tables will be created automatically
4. Application will work with fresh database!

";
?>

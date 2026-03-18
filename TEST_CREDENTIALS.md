# OJT Monitoring System - Test Credentials & Setup Guide

## Database Setup Instructions

After configuring your `.env` file with MySQL credentials, run these commands:

```bash
cd ojtms

# Generate APP_KEY if not already done
php artisan key:generate

# Run migrations to create all tables
php artisan migrate

# Seed the database with test data
php artisan db:seed

# Alternative: Reset and seed (clears all data and reseeds)
php artisan migrate:fresh --seed

# Start the development server
php artisan serve
```

Visit: `http://127.0.0.1:8000/login`

---

## Test User Accounts

### 🔐 ADMIN ROLE

**Account 1:**
- **Username:** `admin123`
- **Password:** `admin123`
- **Email:** `admin@ojtms.local`
- **Name:** John Michael Administrator
- **ID:** ADM-001

**Account 2:**
- **Username:** `admin2`
- **Password:** `password123`
- **Email:** `admin2@ojtms.local`
- **Name:** Jane Rose Smith
- **ID:** ADM-002

**Admin Dashboard Route:** `/admin/dashboard`

**Available Features:**
- ✅ User Management (Create, Edit, Activate/Deactivate, Archive users)
- ✅ Registration Statistics (Users per month/year)
- ✅ System Reports & Downloads
- ✅ User monitoring charts

---

### 🎓 FACULTY ROLE

**Account 1:**
- **Username:** `faculty123`
- **Password:** `faculty123`
- **Email:** `maria.reyes@ojtms.local`
- **Name:** Maria Cruz Reyes
- **ID:** FAC-001
- **Department:** Engineering

**Account 2:**
- **Username:** `faculty2`
- **Password:** `password123`
- **Email:** `antonio.santos@ojtms.local`
- **Name:** Antonio Garcia Santos
- **ID:** FAC-002
- **Department:** Information Technology

**Account 3:**
- **Username:** `faculty3`
- **Password:** `password123`
- **Email:** `elena.fernandez@ojtms.local`
- **Name:** Elena Luz Fernandez
- **ID:** FAC-003
- **Department:** Business Administration

**Faculty Dashboard Route:** `/faculty/dashboard`

**Associated Students:**
- FAC-001 supervises students STU-001, STU-004
- FAC-002 supervises student STU-002
- FAC-003 supervises student STU-003

**Available Features:**
- ✅ Monitor student progress
- ✅ Review and approve documents
- ✅ Manage student incident reports
- ✅ View analytics & charts
- ✅ Unlock documents for resubmission
- ✅ Download reports

---

### 👨‍🎓 STUDENT ROLE

**Account 1 (Approved):**
- **Username:** `student123`
- **Password:** `student123`
- **Email:** `rafael.deleon@ojtms.local`
- **Name:** Rafael De Leon
- **ID:** STU-001
- **Department:** Information Technology
- **Company:** Tech Solutions Inc.
- **Faculty:** Maria Cruz Reyes (FAC-001)
- **Status:** ✅ Registration card approved
- **Sample Data:** 
  - 10 DTR records (80 hours logged)
  - 2 approved documents (Parent Waiver, MOA)
  - 1 pending DTR document
  - 2 incident reports

**Account 2 (Approved):**
- **Username:** `student2`
- **Password:** `password123`
- **Email:** `anna.gonzales@ojtms.local`
- **Name:** Anna Marie Gonzales
- **ID:** STU-002
- **Department:** Engineering
- **Company:** InfoTech Innovations Ltd.
- **Faculty:** Antonio Garcia Santos (FAC-002)
- **Status:** ✅ Registration card approved
- **Sample Data:**
  - 15 DTR records (120 hours logged)
  - 1 approved, 1 rejected document
  - 1 resolved incident report

**Account 3 (Approved):**
- **Username:** `student3`
- **Password:** `password123`
- **Email:** `marcus.aquino@ojtms.local`
- **Name:** Marcus James Aquino
- **ID:** STU-003
- **Department:** Business Administration
- **Company:** Enterprise Solutions Philippines
- **Faculty:** Elena Luz Fernandez (FAC-003)
- **Status:** ✅ Registration card approved

**Account 4 (Not Approved - Testing registration flow):**
- **Username:** `student4`
- **Password:** `password123`
- **Email:** `sophia.torres@ojtms.local`
- **Name:** Sophia Nicole Torres
- **ID:** STU-004
- **Department:** Information Technology
- **Faculty:** Maria Cruz Reyes (FAC-001)
- **Status:** ❌ Registration card not yet approved
- **Company:** Not yet assigned

**Student Dashboard Route:** `/student/dashboard`

**Available Features:**
- ✅ View OJT progress tracker
- ✅ Check remaining required hours (out of 500)
- ✅ Upload documents (with approval workflow)
- ✅ View internship calendar
- ✅ Submit DTR records
- ✅ Report incidents
- ✅ Submit reflections
- ✅ Chat with AI assistant
- ✅ View uploaded documents

---

## Companies (Seed Data)

| Company | Supervisor | Contact | Email |
|---------|-----------|---------|-------|
| Tech Solutions Inc. | Robert Johnson | 02-8888-9999 | robert.johnson@techsolutions.com |
| InfoTech Innovations Ltd. | Maria Santos | 02-8765-4321 | maria.santos@infotech.com |
| Enterprise Solutions Philippines | David Reyes | 02-9876-5432 | david.reyes@enterprise.ph |
| Digital Future Corp | Lisa Fernandez | 02-5555-6666 | lisa.fernandez@digitalfuture.com |
| Cloud Systems Global | James Martinez | 02-7777-8888 | james.martinez@cloudsystems.com |

---

## Document Types (Seed Data)

1. Registration Card
2. Parent Waiver
3. MOA (Notarized)
4. Daily Time Record (DTR)
5. Weekly Report
6. Monthly Appraisal
7. Certificate of Completion
8. Company Endorsement
9. Supervisor Evaluation

---

## Testing Workflows

### ✅ Admin Workflow
1. Login with `admin123 / admin123`
2. Access `/admin/dashboard`
3. Create/Edit/Archive users
4. View registration charts
5. Download reports

### ✅ Faculty Workflow
1. Login with `faculty123 / faculty123`
2. Access `/faculty/dashboard`
3. View assigned students (STU-001, STU-004)
4. Approve/Reject student documents
5. Unlock documents for resubmission
6. Review incident reports
7. Generate analytics

### ✅ Student Workflow
1. Login with `student123 / student123`
2. Access `/student/dashboard`
3. View progress tracker (remaining hours: 500 - 80 = 420 hours)
4. Upload documents
5. Submit DTR records
6. View calendar
7. Report incidents
8. Chat with AI assistant

### ✅ Registration Card Approval (Admin/Faculty)
- Student 4 has no approved registration card
- Faculty can approve to enable document uploads
- Test with student4 account

---

## Database Tables Created

- `users` - All user accounts
- `admins` - Admin profiles
- `faculty` - Faculty profiles
- `students` - Student profiles
- `companies` - Company database
- `internships` - Student internship assignments
- `document_types` - Available document types
- `student_documents` - Uploaded documents
- `dtr_records` - Daily Time Records
- `weekly_reports` - Weekly reports table
- `monthly_appraisals` - Monthly appraisals table
- `internship_calendar` - Calendar entries
- `incident_reports` - Incident reports
- `reflections` - Student reflections
- `ai_analytics` - AI analysis results
- `chatbot_logs` - Chatbot conversation logs

---

## Sample Data Summary

### Total Seeded Users:
- **2 Admin accounts** (Full system access)
- **3 Faculty accounts** (Student monitoring & approval)
- **4 Student accounts** (OJT tracking & document submission)

### Support Data:
- **5 Companies** (For student assignments)
- **9 Document Types** (Standard OJT documents)
- **Test Documents:** Parent Waivers, MOAs, DTRs (with approval/rejection samples)
- **Test DTR Records:** 25 total records for testing hour calculations
- **Test Incidents:** 3 incident reports with various statuses
- **Test Internships:** 2 internship records with date ranges

---

## Notes for Development

- All passwords follow the pattern: `[username]123` or `password123`
- Students STU-001 and STU-002 have the most test data
- Student STU-004 is ideal for testing the registration card approval workflow
- DTR calculations: STU-001 has 80 hours (420 remaining), STU-002 has 120 hours (380 remaining)
- Dates are relative to `now()` so they'll stay current after seeding

---

## Seeder Files Location

```
database/seeders/
├── DatabaseSeeder.php          (Main seeder - calls all others)
├── AdminSeeder.php             (Creates 2 admin accounts)
├── FacultySeeder.php           (Creates 3 faculty accounts)
├── StudentSeeder.php           (Creates 4 student accounts)
├── CompanySeeder.php           (Creates 5 test companies)
├── DocumentTypeSeeder.php      (Creates 9 document types)
└── TestDataSeeder.php          (Creates sample documents, DTR, incidents)
```

---

## Quick Commands Reference

```bash
# Migrate and seed everything
php artisan migrate:fresh --seed

# Seed only (if tables exist)
php artisan db:seed

# Seed specific seeder
php artisan db:seed --class=AdminSeeder

# Start dev server
php artisan serve

# Clear all tables and reseed
php artisan migrate:refresh --seed
```

---

Ready to test! 🚀

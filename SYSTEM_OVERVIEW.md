# Manual Data Audit System - نظام التدقيق اليدوي للبيانات

## System Overview

A comprehensive Laravel-based audit management system designed to support three types of manual audits with full Arabic language support.

## Three Audit Types

### 1. مراجعة بيانات ، معلومات (Data & Information Review)
**Purpose**: Verify the correctness and validity of data fields

**Data Fields Supported**:
- رقم القضية / البلاغ (Case/Report Number)
- البريد الإلكتروني (Email Address)
- رقم الهاتف (Phone Number)
- الرابط / URL (URL/Link)
- رقم المنشأة (Establishment Number)
- اسم الحساب (Account Name)

**Features**:
- Confirm data correctness (Yes/No)
- Add audit notes for errors or missing data
- Provide correction comments or recommendations
- Track each audited item individually
- Color-coded display (green for correct, red for errors)

### 2. اللغة و التحرير (Language & Editing Audit)
**Purpose**: Audit written content for linguistic and formatting quality

**Audit Categories**:
- تنسيق النص (Text formatting)
- حجم الخط (Font size consistency)
- الأخطاء الإملائية (Spelling errors)

**Features**:
- Record linguistic and formatting issues
- Suggest edits or corrections
- Track status of each finding
- Approve text once it meets standards

### 3. تدقيق الاجراءات (Procedural Audit)
**Purpose**: Verify compliance with required procedures

**Procedural Categories**:
- تواصل الشركة (Company communication)
- أرشفة القضية / البلاغ (Case/report archiving)

**Features**:
- Record compliance findings
- Assign predefined statuses
- Track procedural gaps
- Provide recommendations

## Predefined Audit Statuses

The system supports the following statuses (in Arabic):

| Status | Arabic | Description |
|--------|--------|-------------|
| `not_mentioned` | غير مذكور | Not Mentioned |
| `not_updated` | غير محدث | Not Updated |
| `not_added` | غير مضاف | Not Added |
| `not_clarified` | غير موضح | Not Clarified |
| `not_available` | غير متوفر | Not Available |
| `recommendation` | توصية | Recommendation |
| `approved` | معتمد | Approved |

## Database Schema

### Tables

#### 1. `audits`
Main audit records table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| audit_number | string | Unique audit identifier |
| department | string | Department name |
| auditor_name | string | Name of the auditor |
| audit_date | date | Date of audit |
| audit_type | enum | Type: data_and_information, language_and_edit, procedure |
| findings | text | General findings |
| recommendations | text | General recommendations |
| status | enum | Status: pending, in_progress, completed, closed |
| severity | string | Severity level |
| follow_up_date | date | Follow-up date |
| timestamps | timestamp | Created/updated timestamps |

#### 2. `audit_items`
Data & Information Review items

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| audit_id | foreign key | Reference to audits table |
| item_type | enum | Type of data being audited |
| item_value | string | The actual data value |
| is_correct | boolean | Whether data is correct |
| auditor_notes | text | Notes from auditor |
| correction_recommendation | text | Recommended correction |
| timestamps | timestamp | Created/updated timestamps |

#### 3. `audit_findings`
Language & Procedural audit findings

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| audit_id | foreign key | Reference to audits table |
| finding_type | enum | Type: data_review, language_editing, procedural |
| finding_category | string | Category of finding |
| description | text | Description of finding |
| status | enum | Status of the finding |
| correction_suggestion | text | Suggested correction |
| timestamps | timestamp | Created/updated timestamps |

## Models

### Audit Model
**Location**: `app/Models/Audit.php`

**Relationships**:
- `hasMany` AuditItem
- `hasMany` AuditFinding

**Constants**:
- `TYPE_LANGUAGE_AND_EDIT = 'language_and_edit'`
- `TYPE_PROCEDURE = 'procedure'`
- `TYPE_DATA_AND_INFORMATION = 'data_and_information'`

### AuditItem Model
**Location**: `app/Models/AuditItem.php`

**Relationships**:
- `belongsTo` Audit

**Item Types**:
- case_number
- email
- phone
- url
- establishment_number
- account_name

### AuditFinding Model
**Location**: `app/Models/AuditFinding.php`

**Relationships**:
- `belongsTo` Audit

**Finding Types**:
- data_review
- language_editing
- procedural

## Controllers

### AuditController
**Location**: `app/Http/Controllers/AuditController.php`

**Methods**:
- `index()` - List all audits
- `create()` - Show create form
- `store()` - Create new audit
- `show()` - Display audit details with forms
- `edit()` - Show edit form
- `update()` - Update audit
- `destroy()` - Delete audit
- `report()` - Generate comprehensive report

### AuditItemController
**Location**: `app/Http/Controllers/AuditItemController.php`

**Methods**:
- `store()` - Add new audit item
- `update()` - Update audit item
- `destroy()` - Delete audit item

### AuditFindingController
**Location**: `app/Http/Controllers/AuditFindingController.php`

**Methods**:
- `store()` - Add new finding
- `update()` - Update finding
- `destroy()` - Delete finding

## Routes

### Main Routes
```php
GET    /audits              - List all audits
GET    /audits/create       - Create audit form
POST   /audits              - Store new audit
GET    /audits/{id}         - Show audit details
GET    /audits/{id}/edit    - Edit audit form
PUT    /audits/{id}         - Update audit
DELETE /audits/{id}         - Delete audit
GET    /audits/{id}/report  - Generate report
```

### Audit Items Routes
```php
POST   /audits/{audit}/items                    - Add item
PUT    /audits/{audit}/items/{item}             - Update item
DELETE /audits/{audit}/items/{item}             - Delete item
```

### Audit Findings Routes
```php
POST   /audits/{audit}/findings                 - Add finding
PUT    /audits/{audit}/findings/{finding}       - Update finding
DELETE /audits/{audit}/findings/{finding}       - Delete finding
```

## Views

### Main Views

#### `audits/index.blade.php`
- Lists all audits
- Displays audit summary information
- Provides action buttons

#### `audits/create.blade.php`
- Form to create new audit
- Dropdown with three audit types in Arabic
- All required fields

#### `audits/edit.blade.php`
- Form to edit existing audit
- Pre-populated with current values
- Maintains audit type

#### `audits/show.blade.php`
**Dynamic view based on audit type**:
- Shows audit basic information
- Displays type-specific forms:
  - **Data Review**: Form to add items with correctness verification
  - **Language Audit**: Form to add linguistic findings
  - **Procedural Audit**: Form to add procedural findings
- Lists all existing items/findings
- Allows inline deletion
- Color-coded display for easy identification

#### `audits/report.blade.php`
**Comprehensive final report including**:
- Professional header with audit type
- Basic audit information grid
- Summary statistics with visual indicators
- Categorized findings display
- Color-coded status indicators
- General findings and recommendations
- Print-friendly styling
- Report generation timestamp

## Key Features

### 1. Manual Entry System
- Auditors manually enter all audit data
- No automated data collection
- Full control over audit content

### 2. Link to Audited Items
- Each note/item linked to specific audit
- Traceability of all findings
- Easy navigation between related items

### 3. Auditor Tracking
- Auditor name stored with audit
- Audit date recorded
- Timestamp tracking for all changes

### 4. Status Management
- Predefined statuses for consistency
- Status tracking for each finding
- Overall audit status (pending, in_progress, completed, closed)

### 5. Comprehensive Reporting
- Visual statistics and charts
- Categorized findings
- Color-coded severity levels
- Print-optimized layout
- Arabic-first interface

### 6. Data Validation
- Required field enforcement
- Enum validation for consistent data
- Foreign key constraints for data integrity

## Expected Outputs

### 1. Audit Input Forms
✅ **Data & Information Review Form**
- Select data type
- Enter data value
- Mark as correct/incorrect
- Add notes and recommendations

✅ **Language & Editing Form**
- Select category (formatting, font, spelling)
- Add description
- Select status
- Provide correction suggestion

✅ **Procedural Audit Form**
- Select procedural category
- Add description
- Select status (required)
- Provide recommendations

### 2. Auditor Notes and Findings Log
✅ All items/findings displayed on audit detail page
✅ Color-coded for easy identification
✅ Deletable with confirmation
✅ Grouped by audit type

### 3. Comprehensive Final Audit Report
✅ Professional layout with branding
✅ Summary statistics boxes
✅ Categorized findings display
✅ Visual status indicators
✅ Print functionality
✅ Complete audit trail

## Usage Guide

### Creating a New Audit

1. Navigate to `/audits/create`
2. Fill in required fields:
   - Audit Number (unique)
   - Department
   - Auditor Name
   - Audit Date
   - Select Audit Type (one of three)
   - General Findings
   - Status
3. Submit form
4. Redirected to audit list

### Adding Audit Items/Findings

1. Navigate to audit detail page `/audits/{id}`
2. Form displayed based on audit type
3. Fill in specific fields for that type
4. Submit to add item/finding
5. Appears immediately in list below

### Generating Final Report

1. Click "التقرير النهائي" button on audit detail page
2. View comprehensive report with all data
3. Click "طباعة التقرير" to print
4. Report includes:
   - All audit information
   - Statistical summaries
   - Categorized findings
   - Recommendations
   - Status indicators

## Technical Details

### Framework
- Laravel 11.x
- PHP 8.x
- MySQL/MariaDB

### Frontend
- Blade Templates
- Tailwind CSS
- Responsive Design
- Print Stylesheets

### Localization
- Arabic primary language
- English fallback
- RTL support ready

### Security
- CSRF Protection
- Form validation
- SQL injection prevention
- XSS protection

## File Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── AuditController.php
│       ├── AuditItemController.php
│       └── AuditFindingController.php
├── Models/
│   ├── Audit.php
│   ├── AuditItem.php
│   └── AuditFinding.php
database/
└── migrations/
    ├── 2025_12_17_033235_create_audits_table.php
    ├── 2025_12_17_053617_create_audit_items_table.php
    └── 2025_12_17_053618_create_audit_findings_table.php
resources/
└── views/
    └── audits/
        ├── index.blade.php
        ├── create.blade.php
        ├── edit.blade.php
        ├── show.blade.php
        └── report.blade.php
routes/
└── web.php
```

## Installation & Setup

### Database Migration
```bash
php artisan migrate
```

### Starting Development Server
```bash
php artisan serve
```

### Accessing the Application
```
http://localhost:8000/audits
```

## Future Enhancements (Optional)

- [ ] Export report to PDF
- [ ] Excel export functionality
- [ ] Email notifications
- [ ] Audit templates
- [ ] User authentication & roles
- [ ] Audit workflow automation
- [ ] Dashboard with analytics
- [ ] Multi-language support expansion
- [ ] Attachment uploads
- [ ] Audit history tracking

## Support & Documentation

For questions or issues, refer to:
- Laravel Documentation: https://laravel.com/docs
- This System Overview Document
- Code comments in controllers and models

---

**System Version**: 1.0
**Created**: December 17, 2025
**Last Updated**: December 17, 2025

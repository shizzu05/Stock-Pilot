# StockPilot — Software Requirements Document (SRD)
### CCC181 Capstone Project | MSU Main Campus | Sarimanok Esport

---

## 1. Introduction

### 1.1 Purpose
This Software Requirements Document (SRD) defines the functional and non-functional requirements for **StockPilot**, a web-based organizational property and asset management system developed for **Sarimanok Esport** at Mindanao State University – Main Campus. It serves as the authoritative specification for the system's design, development, testing, and evaluation.

### 1.2 Scope
StockPilot provides a centralized platform for:
- Registering and tracking physical assets (gaming equipment, peripherals, accessories)
- Generating and scanning QR codes for rapid item identification
- Managing borrow requests with multi-level approval workflows
- Recording custody transactions and condition inspections
- Generating utilization, lost/damaged, and custody ledger reports
- Maintaining a complete audit trail of all system actions

### 1.3 Definitions and Acronyms

| Term | Definition |
|------|-----------|
| Asset Code | Unique identifier assigned to each item (format: `SP-[CAT]-[NNNN]`) |
| Borrow Request | A formal request submitted by a Member to borrow organization items |
| Custody Transaction | A record of item movement (borrow, return, assignment, maintenance, etc.) |
| QR Code | Machine-readable code encoding the item's URL for quick identification |
| ERD | Entity-Relationship Diagram |
| SRD | Software Requirements Document |
| ISO/IEC 25010 | International standard for software product quality evaluation |

### 1.4 Overview
Section 2 describes general system context. Section 3 lists functional requirements. Section 4 lists non-functional requirements. Section 5 describes constraints. Section 6 covers evaluation methodology.

---

## 2. Overall Description

### 2.1 System Perspective
StockPilot is a standalone web application built on the **Laravel 12** PHP framework. It uses a **SQLite** database for development and **MySQL** for production deployment. It is accessible via any modern web browser on desktop or mobile devices.

### 2.2 User Classes and Roles

| Role | Description | Key Permissions |
|------|-------------|-----------------|
| **Director** | Organization president / property custodian | Full access: manage items, users, approve requests, view all reports and audit log |
| **Officer** | Equipment officer / property handler | Manage items, record transactions and inspections, view reports |
| **Member** | General organization member | Browse items, submit borrow requests, view own request status |
| **Adviser** | Faculty adviser | Read-only access to items, reports, and audit log |

### 2.3 Operating Environment
- **Server:** PHP 8.2+ with extensions: GD, SQLite3/PDO_SQLite, OpenSSL, Mbstring, Fileinfo, Intl, Zip
- **Database:** SQLite (development) / MySQL 8.0+ (production)
- **Client:** Modern web browser (Chrome 100+, Firefox 100+, Safari 15+, Edge 100+)
- **Mobile:** Responsive layout; QR scanning via device camera through `html5-qrcode` library
- **Hosting:** Railway.app or Render.com (free-tier compatible)

### 2.4 Design Constraints
- No native mobile app — web-based only (progressive web approach)
- QR code format: SVG (browser-renderable, no Imagick extension required)
- Email notifications logged to file in development; SMTP-based in production
- No Vue.js/React — Blade templates only (Breeze scaffolding)

---

## 3. Functional Requirements

### FR-01: User Authentication
| ID | Requirement |
|----|-------------|
| FR-01.1 | The system SHALL provide login with email and password |
| FR-01.2 | The system SHALL enforce role-based access control on all protected routes |
| FR-01.3 | The system SHALL prevent inactive accounts from logging in |
| FR-01.4 | The system SHALL redirect users to a role-appropriate dashboard after login |
| FR-01.5 | The system SHALL allow Directors to create, edit, and activate/deactivate user accounts |

### FR-02: Item Registry (Asset Management)
| ID | Requirement |
|----|-------------|
| FR-02.1 | The system SHALL allow Directors and Officers to register new items with name, category, description, quantity, and location |
| FR-02.2 | The system SHALL auto-generate a unique asset code (format: `SP-[CAT]-[NNNN]`) on item creation |
| FR-02.3 | The system SHALL auto-generate an SVG QR code for each item upon registration |
| FR-02.4 | The system SHALL track available quantity separately from total quantity |
| FR-02.5 | The system SHALL support item categories: Equipment, Peripheral, Accessory, Consumable, Furniture, Document, Other |
| FR-02.6 | The system SHALL support item statuses: Available, Borrowed, Under Maintenance, Lost, Unavailable |
| FR-02.7 | The system SHALL allow searching and filtering items by name, category, and status |
| FR-02.8 | All users SHALL be able to view the item registry |

### FR-03: QR Code Management
| ID | Requirement |
|----|-------------|
| FR-03.1 | The system SHALL generate a QR code encoding the item's unique URL |
| FR-03.2 | The system SHALL display the QR code on the item detail page |
| FR-03.3 | The system SHALL provide a printable QR code page with asset code label |
| FR-03.4 | The system SHALL provide SVG download of the QR code |
| FR-03.5 | The system SHALL provide a camera-based QR scanner page redirecting to the scanned item |
| FR-03.6 | The system SHALL provide a manual fallback (asset code input) on the scanner page |

### FR-04: Borrow Request Workflow
| ID | Requirement |
|----|-------------|
| FR-04.1 | Members SHALL be able to submit borrow requests specifying items, quantities, purpose, and return date |
| FR-04.2 | The system SHALL prevent borrow requests for items with insufficient available quantity |
| FR-04.3 | The system SHALL notify the Director via email (logged) when a new request is submitted |
| FR-04.4 | Directors SHALL be able to approve or decline borrow requests with optional notes |
| FR-04.5 | On approval, the system SHALL decrement item available quantity accordingly |
| FR-04.6 | The system SHALL notify the requesting Member via email (logged) on approval or decline |
| FR-04.7 | All users SHALL be able to view borrow requests appropriate to their role |

### FR-05: Custody Transactions
| ID | Requirement |
|----|-------------|
| FR-05.1 | Directors and Officers SHALL be able to record transactions of types: borrow, return, assignment, maintenance-out, maintenance-in, disposal |
| FR-05.2 | Return transactions SHALL restore item available quantity |
| FR-05.3 | Each transaction SHALL record date, type, quantity, from/to user, condition after, and notes |
| FR-05.4 | The system SHALL display transaction history on each item's detail page |
| FR-05.5 | The system SHALL flag overdue transactions (past return date, not yet returned) |

### FR-06: Condition Inspections
| ID | Requirement |
|----|-------------|
| FR-06.1 | Directors and Officers SHALL be able to record condition inspections per item |
| FR-06.2 | Inspection results SHALL include: Good, Fair, Damaged, Lost, Under Maintenance, Unavailable |
| FR-06.3 | Results of Damaged, Lost, Under Maintenance, or Unavailable SHALL automatically update item status |
| FR-06.4 | Each status change triggered by inspection SHALL be recorded in the audit log |

### FR-07: Reports
| ID | Requirement |
|----|-------------|
| FR-07.1 | Directors and Advisers SHALL access an Item Utilization Report (borrowed vs. available counts per category) |
| FR-07.2 | Directors and Advisers SHALL access a Lost/Damaged Items Report |
| FR-07.3 | Directors and Advisers SHALL access a Custody Ledger Report (all transactions with filters) |
| FR-07.4 | All reports SHALL be exportable as CSV files |

### FR-08: Audit Log
| ID | Requirement |
|----|-------------|
| FR-08.1 | The system SHALL automatically record audit entries for: item create/update, status changes, borrow request actions, inspections, and user management changes |
| FR-08.2 | Each audit entry SHALL include timestamp, actor, action, old values, and new values |
| FR-08.3 | Directors and Advisers SHALL be able to search and filter the audit log |

### FR-09: Email Notifications
| ID | Requirement |
|----|-------------|
| FR-09.1 | The system SHALL send email notifications on borrow request submission (to Director) |
| FR-09.2 | The system SHALL send email notifications on request approval or decline (to Member) |
| FR-09.3 | The system SHALL send a weekly overdue digest email to Directors (scheduled command) |
| FR-09.4 | All email events SHALL be logged in the `email_logs` table |

---

## 4. Non-Functional Requirements

### NFR-01: Performance
| ID | Requirement |
|----|-------------|
| NFR-01.1 | Page load time SHALL not exceed 3 seconds on standard broadband connection |
| NFR-01.2 | The system SHALL support at least 25 concurrent users without degradation |
| NFR-01.3 | Database queries SHALL use eager loading to prevent N+1 query problems |

### NFR-02: Usability
| ID | Requirement |
|----|-------------|
| NFR-02.1 | The UI SHALL be responsive and usable on screens ≥ 320px wide |
| NFR-02.2 | Role-based navigation SHALL show only actions relevant to the current user's role |
| NFR-02.3 | All forms SHALL display inline validation error messages |
| NFR-02.4 | The system SHALL display flash success/error messages after every action |
| NFR-02.5 | The QR scanner SHALL work on mobile browsers with camera access |

### NFR-03: Security
| ID | Requirement |
|----|-------------|
| NFR-03.1 | All passwords SHALL be hashed using bcrypt (min. 12 rounds) |
| NFR-03.2 | All forms SHALL include CSRF tokens |
| NFR-03.3 | All routes SHALL enforce role-based middleware before serving content |
| NFR-03.4 | The system SHALL sanitize and validate all user inputs server-side |
| NFR-03.5 | In production, `APP_DEBUG` SHALL be set to `false` |

### NFR-04: Reliability
| ID | Requirement |
|----|-------------|
| NFR-04.1 | Critical operations (QR generation, borrow approval, inspection) SHALL use database transactions |
| NFR-04.2 | The system SHALL maintain a complete audit trail with no gaps |

### NFR-05: Maintainability
| ID | Requirement |
|----|-------------|
| NFR-05.1 | All business logic SHALL reside in Controller or Model classes (not in Blade views) |
| NFR-05.2 | Route names SHALL follow Laravel naming conventions |
| NFR-05.3 | The codebase SHALL follow PSR-12 coding standards |

### NFR-06: Portability / Deployability
| ID | Requirement |
|----|-------------|
| NFR-06.1 | The application SHALL be deployable to Railway.app or Render.com with no code changes |
| NFR-06.2 | Environment-specific configuration SHALL reside exclusively in `.env` |
| NFR-06.3 | A `railway.json` SHALL automate `migrate` and `storage:link` on deploy |

---

## 5. System Constraints

1. **Language & Framework:** PHP 8.2 / Laravel 12 (fixed — no Node.js/React/Vue)
2. **QR Library:** `simplesoftwareio/simple-qrcode` 4.x — SVG format only (no Imagick)
3. **QR Scanning:** `html5-qrcode` CDN library (camera access requires HTTPS in production)
4. **Database:** SQLite (development) / MySQL (production) — no MongoDB or other NoSQL
5. **Authentication:** Laravel Breeze (Blade stack) — no Passport/Sanctum
6. **Email:** Log driver (development) / SMTP (production) — no SendGrid/Mailgun integration
7. **No PHPUnit tests** in Phase 5 — ISO/IEC 25010 survey-based evaluation instead

---

## 6. Evaluation Methodology (ISO/IEC 25010)

The system will be evaluated using a structured survey distributed to:
- **5 Officers** (Director, Officers, Adviser) — system quality characteristics
- **20 Members** — usability and functionality characteristics

### 6.1 Quality Characteristics Under Evaluation

| Characteristic | Sub-characteristics | Instrument |
|---|---|---|
| **Functional Suitability** | Completeness, Correctness, Appropriateness | 5-point Likert survey |
| **Performance Efficiency** | Time behavior, Resource utilization | Response time observation |
| **Usability** | Learnability, Operability, User error protection | 5-point Likert survey |
| **Reliability** | Maturity, Fault tolerance, Recoverability | Error log analysis |
| **Security** | Confidentiality, Integrity, Non-repudiation | Role-access test cases |
| **Maintainability** | Modularity, Reusability, Modifiability | Code review checklist |

### 6.2 Acceptance Criteria
A **weighted mean ≥ 4.20** (out of 5.0) across all ISO/IEC 25010 characteristics constitutes a satisfactory system quality rating.

---

## 7. Database Schema Summary

| Table | Key Fields | Purpose |
|---|---|---|
| `users` | id, name, email, role, is_active | User accounts and roles |
| `items` | id, asset_code, name, category, status, qty_total, qty_available | Asset registry |
| `qr_codes` | id, item_id, qr_data, qr_image_path, generated_at | QR code metadata |
| `borrow_requests` | id, requester_id, status, purpose, return_date | Borrow request headers |
| `borrow_request_items` | id, borrow_request_id, item_id, quantity | Line items per request |
| `custody_transactions` | id, item_id, transaction_type, quantity, from_user_id, to_user_id | All item movements |
| `condition_inspections` | id, item_id, inspected_by, condition_result, triggers_status_change | Inspection records |
| `audit_logs` | id, user_id, action, auditable_type, auditable_id, old_values, new_values | System audit trail |
| `email_logs` | id, type, recipient_email, subject, related_id, status | Email delivery log |

---

## 8. Technology Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel 12 (PHP 8.2) |
| Frontend | Blade templates + Vite + custom CSS |
| Authentication | Laravel Breeze (Blade) |
| QR Generation | simplesoftwareio/simple-qrcode 4.x (SVG) |
| QR Scanning | html5-qrcode (CDN, JavaScript) |
| Database (Dev) | SQLite 3 |
| Database (Prod) | MySQL 8.0 |
| Hosting | Railway.app (free tier) |
| Version Control | Git |

---

*Document Version: 1.0 | Prepared: October 2026 | Course: CCC181 | Institution: MSU Main Campus*

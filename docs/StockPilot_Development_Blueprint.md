# 📋 STOCKPILOT — DEVELOPMENT BLUEPRINT
### Phase: Oct 26–28 | Deliverable: Development Blueprint
**Project:** StockPilot — Web-Based Organizational Property & Asset Management System with QR Code Tracking and Analytics
**Organization:** SME Sarimanok Esport · Mindanao State University – Main Campus
**Course:** CCC181 – Applications Development and Emerging Technologies
**Proponents:** Hadji Ismael, Zodais A. · Eza, Abdul Halim B.
**Instructor:** Anuar Rakim
**Tech Stack:** Laravel (PHP) · MySQL · HTML/CSS/JavaScript · QR Code Library · Laravel Mail · Laravel Scheduler

---

## TABLE OF CONTENTS
1. [Finalized Requirements](#1-finalized-requirements)
2. [Database ERD](#2-database-erd)
3. [Workflow Maps](#3-workflow-maps)
4. [UI Design Wireframes](#4-ui-design-wireframes)
5. [Implementation Checklist](#5-implementation-checklist)

---

## 1. FINALIZED REQUIREMENTS

### 1.1 Actors / User Roles

| Role | Code | Description |
|---|---|---|
| Director of Property Management | DIRECTOR | Administrator. Full access to all records, reports, user management, and request approval. |
| Officer | OFFICER | Can record custody transactions, inspections, damage/maintenance entries. |
| Member / Borrower | MEMBER | Can browse items, view own records, and submit borrow requests. |
| Adviser / Reviewer | ADVISER | Read-only access to dashboard, reports, and audit logs. |

---

### 1.2 Functional Requirements

| # | Requirement | Actor(s) |
|---|---|---|
| **FR-01** | The system shall allow users to log in with a username/email and password secured by Laravel's built-in authentication, Bcrypt hashing, and CSRF protection. | All |
| **FR-02** | The system shall enforce role-based access control (DIRECTOR, OFFICER, MEMBER, ADVISER) so that each actor can only access permitted features and data. | All |
| **FR-03** | The DIRECTOR shall be able to create, update, deactivate, and assign roles to user accounts. | DIRECTOR |
| **FR-04** | The system shall allow the DIRECTOR and OFFICER to register an item with the following fields: asset code (auto-generated, unique), name, category/type, quantity, status, recorded location, and custodian. | DIRECTOR, OFFICER |
| **FR-05** | The system shall automatically generate a unique QR code for each registered item that encodes the item's URL record. | DIRECTOR, OFFICER |
| **FR-06** | The system shall allow the DIRECTOR to export/print the QR code image for physical attachment to items. | DIRECTOR |
| **FR-07** | The system shall allow any authenticated user with a camera-equipped device to scan an item's QR code to open that item's record in the browser. | All |
| **FR-08** | The system shall allow the DIRECTOR and OFFICER to filter and search items by type, status, category, and availability. | DIRECTOR, OFFICER |
| **FR-09** | The system shall allow the DIRECTOR and OFFICER to record custody transactions (assignment, borrowing, return, transfer) against an item, capturing transaction type, date, parties involved, quantity, and condition notes. | DIRECTOR, OFFICER |
| **FR-10** | The system shall allow the DIRECTOR and OFFICER to record condition inspections, including damage, loss, or unusable status, and maintenance entries for each item. | DIRECTOR, OFFICER |
| **FR-11** | When an item is recorded as damaged during a return or inspection, the system shall automatically update the item's status to "Under Maintenance" or "Unavailable." | System (auto) |
| **FR-12** | An item with status "Under Maintenance" or "Unavailable" shall not appear as available for member borrow requests. | System (auto) |
| **FR-13** | MEMBERS shall be able to browse the item registry with real-time availability status, filter by category/type, and view item details. | MEMBER |
| **FR-14** | MEMBERS shall be able to select one or more available items, specify the event and required dates, and submit a Borrower Request. | MEMBER |
| **FR-15** | Upon submission of a Borrower Request, the system shall automatically send an email notification to the DIRECTOR containing the request details, requester name, items requested, and event date. | System (auto) |
| **FR-16** | The DIRECTOR shall be able to approve or decline a Borrower Request within the system; the outcome shall be recorded and the item availability updated accordingly. | DIRECTOR |
| **FR-17** | The system shall automatically send a weekly email digest (via Laravel Scheduler) to the DIRECTOR listing all borrowed items past their expected return date. | System (auto) |
| **FR-18** | The system shall maintain a full transaction history (audit log) recording who performed each action and when. | System (auto) |
| **FR-19** | The DIRECTOR and ADVISER shall be able to view the Dashboard showing item counts by category and status, recent transactions, and overdue borrowings. | DIRECTOR, ADVISER |
| **FR-20** | The DIRECTOR shall be able to generate and export (PDF/CSV) the following reports: (a) Monthly Asset Utilization Report, (b) Lost/Damaged Goods Report, (c) Current Custody Ledger. | DIRECTOR |
| **FR-21** | MEMBERS shall be able to view their own borrowing history and current custody records. | MEMBER |
| **FR-22** | The ADVISER shall have read-only access to the dashboard, all reports, and audit logs; they may not create, edit, or delete any records. | ADVISER |

---

### 1.3 Non-Functional Requirements

| # | Requirement | Category |
|---|---|---|
| **NFR-01** | All user passwords shall be hashed using Bcrypt. Forms shall use CSRF tokens. Sessions shall expire after a configurable period of inactivity. | Security |
| **NFR-02** | The system shall enforce HTTPS in production; browser-based QR scanning shall require a secure context. | Security |
| **NFR-03** | Role-based middleware shall be applied to all routes so that unauthorized access attempts return an appropriate error response. | Security |
| **NFR-04** | The system shall be usable on desktop and mobile browsers (responsive design). QR scanning shall work on any camera-equipped mobile device. | Usability |
| **NFR-05** | All primary user actions (item lookup, request submission, transaction recording) shall complete within 3 seconds under normal network conditions. | Performance |
| **NFR-06** | The system shall handle up to 25 concurrent users (5 officers + 20 members) without degradation of core functions. | Scalability |
| **NFR-07** | The database shall enforce referential integrity via foreign key constraints. Critical transactions shall use database transactions to prevent partial writes. | Reliability |
| **NFR-08** | The codebase shall follow Laravel's MVC conventions; all routes, controllers, and models shall be clearly named and organized to support handoff to the incoming Director. | Maintainability |
| **NFR-09** | The system shall collect only the personal data fields necessary to deliver each feature (data minimization principle). | Privacy |
| **NFR-10** | The system shall be deployable on free-tier cloud hosting (e.g., Railway, Render, or shared hosting with PHP 8.x and MySQL). | Deployability |

---

## 2. DATABASE ERD

### 2.1 Entity-Relationship Diagram (Textual / Structured)

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        STOCKPILOT DATABASE SCHEMA                           │
└─────────────────────────────────────────────────────────────────────────────┘

[users] ────────────────────────────────── 1:M ─── [custody_transactions]
   │                                                         │
   │                                                         │
   └── 1:M ── [borrow_requests] ──── 1:M ─────── [borrow_request_items]
                                                             │
[items] ─────────────────────────────────────────────────── M:1
   │
   ├── 1:1 ── [qr_codes]
   ├── 1:M ── [custody_transactions]
   ├── 1:M ── [borrow_request_items]
   ├── 1:M ── [condition_inspections]
   └── 1:M ── [audit_logs]

[users] ─── 1:M ── [audit_logs]
[users] ─── 1:M ── [condition_inspections]
```

---

### 2.2 Table Definitions

#### TABLE: `users`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique user ID |
| `name` | VARCHAR(150) | NOT NULL | Full name |
| `email` | VARCHAR(255) | NOT NULL, UNIQUE | Login email |
| `password` | VARCHAR(255) | NOT NULL | Bcrypt-hashed password |
| `role` | ENUM('director','officer','member','adviser') | NOT NULL, DEFAULT 'member' | Access role |
| `is_active` | TINYINT(1) | NOT NULL, DEFAULT 1 | Account active flag |
| `email_verified_at` | TIMESTAMP | NULLABLE | Email verification timestamp |
| `remember_token` | VARCHAR(100) | NULLABLE | Laravel remember-me token |
| `created_at` | TIMESTAMP | NOT NULL, DEFAULT NOW() | Record creation |
| `updated_at` | TIMESTAMP | NOT NULL | Last update |

---

#### TABLE: `items`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique item ID |
| `asset_code` | VARCHAR(30) | NOT NULL, UNIQUE | Auto-generated unique code (e.g., `SP-EQP-0001`) |
| `name` | VARCHAR(200) | NOT NULL | Item name |
| `category` | VARCHAR(100) | NOT NULL | Category/type (e.g., Equipment, Design Materials, Merchandise) |
| `description` | TEXT | NULLABLE | Optional description |
| `quantity_total` | INT UNSIGNED | NOT NULL, DEFAULT 1 | Total quantity owned |
| `quantity_available` | INT UNSIGNED | NOT NULL, DEFAULT 1 | Current available quantity |
| `status` | ENUM('available','borrowed','under_maintenance','unavailable','lost') | NOT NULL, DEFAULT 'available' | Item status |
| `recorded_location` | VARCHAR(255) | NULLABLE | Last known/recorded location |
| `custodian_id` | BIGINT UNSIGNED | FK → users.id, NULLABLE | Current custodian (user) |
| `registered_by` | BIGINT UNSIGNED | FK → users.id, NOT NULL | User who registered the item |
| `created_at` | TIMESTAMP | NOT NULL | Record creation |
| `updated_at` | TIMESTAMP | NOT NULL | Last update |

---

#### TABLE: `qr_codes`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique QR record ID |
| `item_id` | BIGINT UNSIGNED | FK → items.id, NOT NULL, UNIQUE | One QR per item |
| `qr_data` | TEXT | NOT NULL | Encoded URL pointing to item record |
| `qr_image_path` | VARCHAR(500) | NULLABLE | Path to generated QR image file |
| `generated_at` | TIMESTAMP | NOT NULL, DEFAULT NOW() | Generation timestamp |
| `generated_by` | BIGINT UNSIGNED | FK → users.id, NOT NULL | User who generated QR |

---

#### TABLE: `custody_transactions`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique transaction ID |
| `item_id` | BIGINT UNSIGNED | FK → items.id, NOT NULL | Item involved |
| `transaction_type` | ENUM('assignment','borrowing','return','transfer') | NOT NULL | Type of custody change |
| `quantity` | INT UNSIGNED | NOT NULL, DEFAULT 1 | Quantity involved |
| `from_user_id` | BIGINT UNSIGNED | FK → users.id, NULLABLE | Transferring from (nullable for initial assignment) |
| `to_user_id` | BIGINT UNSIGNED | FK → users.id, NULLABLE | Receiving user |
| `recorded_by` | BIGINT UNSIGNED | FK → users.id, NOT NULL | Officer/Director who recorded it |
| `transaction_date` | DATE | NOT NULL | Date of the transaction |
| `expected_return_date` | DATE | NULLABLE | For borrowing transactions |
| `actual_return_date` | DATE | NULLABLE | Filled upon return |
| `condition_before` | ENUM('good','fair','damaged','lost') | NULLABLE | Condition before transaction |
| `condition_after` | ENUM('good','fair','damaged','lost') | NULLABLE | Condition after transaction |
| `notes` | TEXT | NULLABLE | Additional notes |
| `borrow_request_id` | BIGINT UNSIGNED | FK → borrow_requests.id, NULLABLE | Linked borrow request (if applicable) |
| `created_at` | TIMESTAMP | NOT NULL | Record creation |
| `updated_at` | TIMESTAMP | NOT NULL | Last update |

---

#### TABLE: `borrow_requests`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique request ID |
| `requester_id` | BIGINT UNSIGNED | FK → users.id, NOT NULL | Member who submitted the request |
| `event_name` | VARCHAR(255) | NOT NULL | Name of the event requiring items |
| `event_date` | DATE | NOT NULL | Date of the event |
| `expected_return_date` | DATE | NOT NULL | Expected date of item return |
| `status` | ENUM('pending','approved','declined','returned','cancelled') | NOT NULL, DEFAULT 'pending' | Request status |
| `reviewed_by` | BIGINT UNSIGNED | FK → users.id, NULLABLE | Director who reviewed the request |
| `review_notes` | TEXT | NULLABLE | Director's approval/decline note |
| `reviewed_at` | TIMESTAMP | NULLABLE | Timestamp of review decision |
| `email_sent_at` | TIMESTAMP | NULLABLE | Timestamp when notification email was sent |
| `created_at` | TIMESTAMP | NOT NULL | Submission timestamp |
| `updated_at` | TIMESTAMP | NOT NULL | Last update |

---

#### TABLE: `borrow_request_items`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique row ID |
| `borrow_request_id` | BIGINT UNSIGNED | FK → borrow_requests.id, NOT NULL | Parent request |
| `item_id` | BIGINT UNSIGNED | FK → items.id, NOT NULL | Item being requested |
| `quantity_requested` | INT UNSIGNED | NOT NULL, DEFAULT 1 | Quantity needed |
| `quantity_approved` | INT UNSIGNED | NULLABLE | Quantity actually approved |

---

#### TABLE: `condition_inspections`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique inspection ID |
| `item_id` | BIGINT UNSIGNED | FK → items.id, NOT NULL | Item inspected |
| `inspected_by` | BIGINT UNSIGNED | FK → users.id, NOT NULL | Officer/Director who inspected |
| `inspection_date` | DATE | NOT NULL | Date of inspection |
| `condition_result` | ENUM('good','fair','damaged','lost','under_maintenance','unavailable') | NOT NULL | Inspection result |
| `notes` | TEXT | NULLABLE | Inspection notes |
| `triggers_status_change` | TINYINT(1) | NOT NULL, DEFAULT 0 | 1 if this inspection changed item status |
| `created_at` | TIMESTAMP | NOT NULL | Record creation |

---

#### TABLE: `audit_logs`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique log entry ID |
| `user_id` | BIGINT UNSIGNED | FK → users.id, NULLABLE | Actor (null for system actions) |
| `action` | VARCHAR(100) | NOT NULL | Action verb (e.g., `item.created`, `request.approved`) |
| `auditable_type` | VARCHAR(100) | NOT NULL | Model class name (e.g., `App\Models\Item`) |
| `auditable_id` | BIGINT UNSIGNED | NOT NULL | ID of affected record |
| `old_values` | JSON | NULLABLE | Snapshot before change |
| `new_values` | JSON | NULLABLE | Snapshot after change |
| `ip_address` | VARCHAR(45) | NULLABLE | Actor's IP address |
| `user_agent` | VARCHAR(500) | NULLABLE | Browser/device string |
| `created_at` | TIMESTAMP | NOT NULL | Log timestamp |

---

#### TABLE: `email_logs`
| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Unique log ID |
| `type` | ENUM('borrow_request_notify','weekly_overdue_digest') | NOT NULL | Email type |
| `recipient_email` | VARCHAR(255) | NOT NULL | Recipient address |
| `subject` | VARCHAR(255) | NOT NULL | Email subject line |
| `related_id` | BIGINT UNSIGNED | NULLABLE | ID of related record (e.g., borrow_request.id) |
| `sent_at` | TIMESTAMP | NULLABLE | Delivery timestamp |
| `status` | ENUM('queued','sent','failed') | NOT NULL, DEFAULT 'queued' | Delivery status |
| `error_message` | TEXT | NULLABLE | Failure reason if applicable |
| `created_at` | TIMESTAMP | NOT NULL | Record creation |

---

### 2.3 ERD Relationship Summary

```
users ──────────────────────── 1 : M ──── items (custodian_id)
users ──────────────────────── 1 : M ──── items (registered_by)
users ──────────────────────── 1 : M ──── borrow_requests (requester_id)
users ──────────────────────── 1 : M ──── borrow_requests (reviewed_by)
users ──────────────────────── 1 : M ──── custody_transactions (from_user_id)
users ──────────────────────── 1 : M ──── custody_transactions (to_user_id)
users ──────────────────────── 1 : M ──── custody_transactions (recorded_by)
users ──────────────────────── 1 : M ──── condition_inspections (inspected_by)
users ──────────────────────── 1 : M ──── audit_logs (user_id)
users ──────────────────────── 1 : M ──── qr_codes (generated_by)

items ──────────────────────── 1 : 1 ──── qr_codes (item_id)
items ──────────────────────── 1 : M ──── custody_transactions (item_id)
items ──────────────────────── 1 : M ──── condition_inspections (item_id)
items ──────────────────────── 1 : M ──── borrow_request_items (item_id)

borrow_requests ────────────── 1 : M ──── borrow_request_items (borrow_request_id)
borrow_requests ────────────── 1 : M ──── custody_transactions (borrow_request_id)
```

---

### 2.4 ERD Mermaid Diagram

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email
        varchar password
        enum role
        tinyint is_active
        timestamp created_at
    }
    items {
        bigint id PK
        varchar asset_code
        varchar name
        varchar category
        int quantity_total
        int quantity_available
        enum status
        varchar recorded_location
        bigint custodian_id FK
        bigint registered_by FK
    }
    qr_codes {
        bigint id PK
        bigint item_id FK
        text qr_data
        varchar qr_image_path
        timestamp generated_at
        bigint generated_by FK
    }
    custody_transactions {
        bigint id PK
        bigint item_id FK
        enum transaction_type
        int quantity
        bigint from_user_id FK
        bigint to_user_id FK
        bigint recorded_by FK
        date transaction_date
        date expected_return_date
        date actual_return_date
        enum condition_before
        enum condition_after
        bigint borrow_request_id FK
    }
    borrow_requests {
        bigint id PK
        bigint requester_id FK
        varchar event_name
        date event_date
        date expected_return_date
        enum status
        bigint reviewed_by FK
        timestamp reviewed_at
        timestamp email_sent_at
    }
    borrow_request_items {
        bigint id PK
        bigint borrow_request_id FK
        bigint item_id FK
        int quantity_requested
        int quantity_approved
    }
    condition_inspections {
        bigint id PK
        bigint item_id FK
        bigint inspected_by FK
        date inspection_date
        enum condition_result
        text notes
        tinyint triggers_status_change
    }
    audit_logs {
        bigint id PK
        bigint user_id FK
        varchar action
        varchar auditable_type
        bigint auditable_id
        json old_values
        json new_values
        timestamp created_at
    }
    email_logs {
        bigint id PK
        enum type
        varchar recipient_email
        bigint related_id
        timestamp sent_at
        enum status
    }

    users ||--o{ items : "custodian_id"
    users ||--o{ items : "registered_by"
    users ||--o{ borrow_requests : "requester_id"
    users ||--o{ borrow_requests : "reviewed_by"
    users ||--o{ custody_transactions : "from_user_id"
    users ||--o{ custody_transactions : "to_user_id"
    users ||--o{ custody_transactions : "recorded_by"
    users ||--o{ condition_inspections : "inspected_by"
    users ||--o{ audit_logs : "user_id"
    users ||--o{ qr_codes : "generated_by"
    items ||--|| qr_codes : "item_id"
    items ||--o{ custody_transactions : "item_id"
    items ||--o{ condition_inspections : "item_id"
    items ||--o{ borrow_request_items : "item_id"
    borrow_requests ||--o{ borrow_request_items : "borrow_request_id"
    borrow_requests ||--o{ custody_transactions : "borrow_request_id"
```

---

## 3. WORKFLOW MAPS

### 3.1 Borrower Request Workflow

```
MEMBER                              SYSTEM                           DIRECTOR
  │                                    │                                │
  │── [1] Log in ──────────────────>   │                                │
  │                                    │── Validate credentials         │
  │<── [2] Redirect to Member Dashboard│                                │
  │                                    │                                │
  │── [3] Browse Item Registry ─────>  │                                │
  │       (filter by category/type)    │── Query items WHERE            │
  │                                    │   status = 'available'         │
  │<── [4] Item List w/ Availability ──│                                │
  │                                    │                                │
  │── [5] Select Items + Quantities ─> │                                │
  │── [6] Fill Request Form ────────>  │                                │
  │       (event name, event date,     │                                │
  │        expected return date)       │                                │
  │                                    │                                │
  │── [7] Submit Request ───────────>  │                                │
  │                                    │── [8] Validate form inputs     │
  │                                    │── [9] Check item availability  │
  │                                    │       (re-check before save)   │
  │                                    │── [10] INSERT borrow_request   │
  │                                    │        + borrow_request_items  │
  │                                    │── [11] Queue email notification│
  │<── [12] Success confirmation ───── │                                │
  │         (Request #BR-XXXX pending) │                                │
  │                                    │── [13] Send Email Notification ──> Director's inbox
  │                                    │        (Laravel Mail)          │
  │                                    │                                │
  │                                    │                          [14] Director logs in
  │                                    │                          [15] Opens Borrow Requests list
  │                                    │                          [16] Reviews request details
  │                                    │                          [17] Clicks APPROVE or DECLINE
  │                                    │                                │
  │                                    │<── [18] POST decision ─────────│
  │                                    │── [19] UPDATE borrow_request   │
  │                                    │        status + reviewed_by    │
  │                                    │── [20] If APPROVED:            │
  │                                    │        UPDATE items.quantity_available -= qty
  │                                    │        INSERT custody_transaction (borrowing)
  │                                    │── [21] Write audit_log entry   │
  │                                    │                                │
  │<── [22] Member sees updated status │                                │
  │         in "My Requests" list      │                                │
```

**Key Decision Points:**
- **Step 9:** If an item becomes unavailable between browse and submit → show inline error, block submission.
- **Step 17 (APPROVE):** `quantity_available` decremented; item status may change to `borrowed` if all units are out.
- **Step 17 (DECLINE):** No inventory change; `review_notes` stored.
- **Step 20 (Return):** Officer records a return custody_transaction → `quantity_available` incremented; condition checked → if damaged, item status → `under_maintenance`/`unavailable`.

---

### 3.2 QR Code Scanning Sequence

```
STEP  ACTOR           ACTION                          SYSTEM RESPONSE
────  ──────────────  ──────────────────────────────  ─────────────────────────────────────
 1    Director/       Registers a new item in system  System auto-generates:
      Officer         (asset_code, name, category,    • asset_code (e.g., SP-EQP-0001)
                       quantity, location)             • INSERT into items table

 2    System          Auto-generates QR code          • Encodes URL: https://stockpilot.app/items/{item_id}
      (triggered on   on item creation                • Generates QR image (PNG/SVG)
       item save)                                     • Stores path in qr_codes table
                                                      • Writes audit_log

 3    Director        Views item detail page          Page shows QR code image + "Download/Print" button

 4    Director        Downloads & prints QR code      QR image served as download
                       → physically attaches to item

  ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─  SCANNING EVENT  ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─

 5    Any User        Opens StockPilot in mobile      Browser requests camera permission
                       browser → taps "Scan QR"       (requires HTTPS / localhost)

 6    Any User        Points camera at QR label       JS QR library decodes QR data
                       on physical item                → extracts item URL

 7    System          Redirects to item record URL    GET /items/{item_id}
                                                      → Laravel Auth middleware checks login:
                                                        • Not logged in → redirect to login page
                                                          (then redirect back after login)
                                                        • Logged in → load item record

 8    System          Renders item record page        Shows: asset_code, name, category,
                                                      status, quantity, custodian,
                                                      transaction history, QR image

 9    Officer/        If authorized: taps             Form opens (transaction type, quantity,
      Director        "Record Update"                 condition, notes, date)

10    Officer/        Submits update                  System records custody_transaction
      Director                                        or condition_inspection;
                                                      updates items.status / quantity_available;
                                                      writes audit_log
```

**Browser QR Scanning Stack:**
- Library: `instascan` or `html5-qrcode` (JS)
- Requires: `navigator.mediaDevices.getUserMedia` → HTTPS or `localhost`
- Fallback: Manual asset code entry field if camera unavailable

---

### 3.3 Email Notification Workflow

#### 3.3.1 Borrow Request Email (Immediate)

```
Trigger:  Member submits a Borrow Request (FR-14)

SEQUENCE:
[1] BorrowRequestController@store()
      → Validates form
      → DB::transaction() {
            INSERT borrow_requests (status='pending')
            INSERT borrow_request_items (for each item)
        }
      → Dispatch: Mail::to(director@email)->send(new BorrowRequestNotification($request))
            OR:  Mail::to(director@email)->queue(new BorrowRequestNotification($request))
      → UPDATE borrow_requests.email_sent_at = NOW()
      → INSERT email_logs (type='borrow_request_notify', status='sent')
      → Return success response to member

EMAIL CONTENT:
  Subject : [StockPilot] New Borrow Request – {event_name} on {event_date}
  Body    : 
    Requestor   : {member name}
    Event       : {event name}
    Event Date  : {event date}
    Return By   : {expected return date}
    Items Requested:
      • {item name} × {qty}  (Status: Available)
      • …
    [View & Review Request] → link to /admin/borrow-requests/{id}
```

#### 3.3.2 Weekly Overdue Digest Email (Scheduled)

```
Trigger:  Laravel Scheduler — every Monday 8:00 AM (configurable)
          App\Console\Kernel: $schedule->job(new SendOverdueDigest)->weeklyOn(1, '08:00');

SEQUENCE:
[1] SendOverdueDigest Job::handle()
      → Query custody_transactions WHERE:
            transaction_type = 'borrowing'
            AND actual_return_date IS NULL
            AND expected_return_date < CURDATE()
      → Group overdue records by item
      → If results found:
            Mail::to(director@email)->send(new WeeklyOverdueDigest($overdueItems))
            INSERT email_logs (type='weekly_overdue_digest', status='sent')
      → If no overdue items:
            Skip email (no empty digest)

EMAIL CONTENT:
  Subject : [StockPilot] Weekly Overdue Digest – {n} Item(s) Overdue as of {date}
  Body    :
    The following items are past their expected return date:

    Item         | Borrower      | Expected Return | Days Overdue
    -------------|---------------|-----------------|-------------
    {item name}  | {user name}   | {date}          | {n} days
    …

    [View Full Report] → link to /admin/reports/custody-ledger
```

---

## 4. UI DESIGN WIREFRAMES

> **Legend:** `[ Button ]`  `(○ Radio)` `[✓ Checkbox]` `[ Input Field ________ ]` `[▼ Dropdown]`

---

### 4.1 Login Page

```
┌─────────────────────────────────────────────────────┐
│              🏷  S T O C K P I L O T                │
│      Property & Asset Management — SME Sarimanok    │
│ ─────────────────────────────────────────────────── │
│                                                     │
│   Email Address                                     │
│   [ _________________________________ ]             │
│                                                     │
│   Password                                          │
│   [ _________________________________ ] [👁]        │
│                                                     │
│   [✓] Remember me                                   │
│                                                     │
│            [ LOG IN ]  ← primary CTA                │
│                                                     │
│         Forgot your password? →  [Reset]            │
│ ─────────────────────────────────────────────────── │
│  © 2026 StockPilot · MSU Main Campus · CCC181      │
└─────────────────────────────────────────────────────┘

Components: Laravel Auth form, CSRF token hidden input,
            Bcrypt validation server-side.
Mobile: Single-column, full-width fields. Touch-friendly.
```

---

### 4.2 Director Dashboard

```
┌──────────────────────────────────────────────────────────────────────┐
│ [≡] StockPilot          Director of Property Management   [👤 logout]│
├──────────────────────────────────────────────────────────────────────┤
│  SIDEBAR          │          MAIN CONTENT AREA                       │
│ ──────────────    │ ─────────────────────────────────────────────    │
│ 🏠 Dashboard      │  SUMMARY CARDS                                   │
│ 📦 Item Registry  │  ┌──────────┐ ┌──────────┐ ┌──────────┐         │
│ 📋 Transactions   │  │ Total    │ │Available │ │ Borrowed │         │
│ 📝 Borrow Req.   │  │  Items   │ │  Items   │ │  Items   │         │
│     (3 pending)   │  │   42     │ │   35     │ │    5     │         │
│ 🔍 Inspections    │  └──────────┘ └──────────┘ └──────────┘         │
│ 👥 User Mgmt      │  ┌──────────┐ ┌──────────┐                      │
│ 📊 Reports        │  │ Under    │ │  Overdue │                      │
│ 📜 Audit Log      │  │Maintenance│ │ Borrows │                      │
│                   │  │    2     │ │    1     │                      │
│                   │  └──────────┘ └──────────┘                      │
│                   │                                                  │
│                   │  PENDING BORROW REQUESTS                         │
│                   │  ┌─────────────────────────────────────────┐    │
│                   │  │ #  Requestor   Event      Date  Status   │    │
│                   │  │ 1  J.Santos    Game Night 11/1  pending  │    │
│                   │  │ 2  M.Cruz      Meeting    11/3  pending  │    │
│                   │  │         [ View All Requests ]            │    │
│                   │  └─────────────────────────────────────────┘    │
│                   │                                                  │
│                   │  RECENT TRANSACTIONS          OVERDUE ITEMS      │
│                   │  ┌─────────────────────┐  ┌────────────────┐   │
│                   │  │ [Latest 5 records]  │  │ [Overdue list] │   │
│                   │  └─────────────────────┘  └────────────────┘   │
└──────────────────────────────────────────────────────────────────────┘

Role-based: Director sees all panels + Borrow Request management.
            Adviser sees summary cards + reports (read-only, no Borrow Req. panel).
```

---

### 4.3 Item Registry (Mobile-Friendly)

```
DESKTOP VIEW:
┌──────────────────────────────────────────────────────────────────┐
│ Item Registry                          [ + Register New Item ]   │
│ ──────────────────────────────────────────────────────────────── │
│  Search: [ _______________ ]  Category: [▼ All ]  Status: [▼ All]│
│                                                    [ 🔍 Filter ] │
│ ──────────────────────────────────────────────────────────────── │
│  Asset Code │ Name             │ Category │ Qty │ Status │ Action │
│ ────────────┼──────────────────┼──────────┼─────┼────────┼─────── │
│ SP-EQP-0001 │ Ring Light       │ Equipment│  2  │ ✅ Avail│ [View] │
│ SP-DES-0002 │ Tarpaulin Stand  │ Design   │  3  │ ✅ Avail│ [View] │
│ SP-MER-0003 │ Mtn Dew Tumbler  │ Merch    │  5  │ 🔴 Borrow│[View]│
│ SP-EQP-0004 │ HDMI Cable       │ Equipment│  1  │ 🟡 Maint.│[View]│
│                                         Showing 1–10 of 42  [›]  │
└──────────────────────────────────────────────────────────────────┘

MOBILE VIEW (stacked cards):
┌──────────────────────────────────┐
│  🔍 [Search items..._________ ]  │
│  [▼ Category] [▼ Status] [Filter]│
├──────────────────────────────────┤
│ SP-EQP-0001                      │
│ Ring Light          ✅ Available  │
│ Equipment  ·  Qty: 2             │
│                        [ View ]  │
├──────────────────────────────────┤
│ SP-DES-0002                      │
│ Tarpaulin Stand     ✅ Available  │
│ Design Materials  ·  Qty: 3      │
│                        [ View ]  │
├──────────────────────────────────┤
│  [ + Register New Item ]         │
└──────────────────────────────────┘

Components: Responsive table (Tailwind / Bootstrap grid),
            Search (JS real-time + server-side),
            Pagination (Laravel paginate()),
            Status badges (color-coded pills).
```

---

### 4.4 Item Detail Page (with QR Code)

```
┌──────────────────────────────────────────────────────────┐
│ ← Back to Registry     Item Detail — SP-EQP-0001         │
│ ──────────────────────────────────────────────────────── │
│  ┌──────────────────────────┐  ┌──────────────────────┐  │
│  │   ITEM INFORMATION       │  │     QR CODE          │  │
│  │                          │  │  ┌────────────────┐  │  │
│  │  Name:  Ring Light       │  │  │                │  │  │
│  │  Code:  SP-EQP-0001      │  │  │   [QR IMAGE]   │  │  │
│  │  Cat.:  Equipment        │  │  │                │  │  │
│  │  Qty Total:   2          │  │  └────────────────┘  │  │
│  │  Qty Avail.:  2          │  │  [ ⬇ Download PNG ]  │  │
│  │  Status: ✅ Available    │  │  [ 🖨 Print ]         │  │
│  │  Location: Storage Room  │  └──────────────────────┘  │
│  │  Custodian: J. Dela Cruz │                             │
│  └──────────────────────────┘                             │
│                                                          │
│  ACTION BUTTONS (Director/Officer only):                  │
│  [ 📋 Record Transaction ]  [ 🔍 Record Inspection ]      │
│  [ ✏ Edit Item ]            [ 🗑 Deactivate Item ]        │
│                                                          │
│  TRANSACTION HISTORY                                     │
│  ┌───────────────────────────────────────────────────┐   │
│  │ Date       │ Type       │ By/To       │ Condition  │   │
│  │ 2026-10-10 │ Assignment │ J.Dela Cruz │ Good       │   │
│  │ 2026-10-15 │ Borrowing  │ M.Santos   │ Good       │   │
│  │ 2026-10-18 │ Return     │ M.Santos   │ Good       │   │
│  └───────────────────────────────────────────────────┘   │
└──────────────────────────────────────────────────────────┘
```

---

### 4.5 QR Scanner Page (Mobile)

```
┌──────────────────────────────────┐
│ ←  Scan Item QR Code             │
│ ────────────────────────────────-│
│                                  │
│  ┌────────────────────────────┐  │
│  │                            │  │
│  │   [ CAMERA VIEWFINDER ]    │  │
│  │                            │  │
│  │    ┌──────────────┐        │  │
│  │    │   SCAN ZONE  │        │  │
│  │    └──────────────┘        │  │
│  │                            │  │
│  └────────────────────────────┘  │
│                                  │
│  — OR enter asset code manually —│
│  [ SP-_______________________  ] │
│  [ Go ]                          │
│                                  │
│  ℹ️ Point camera at QR label on   │
│     the physical item            │
└──────────────────────────────────┘
```

---

### 4.6 Borrower Request Form (Member)

```
┌──────────────────────────────────────────────────────────┐
│ Submit a Borrow Request                                  │
│ ──────────────────────────────────────────────────────── │
│                                                          │
│  Event Name   [ __________________________________ ]     │
│  Event Date   [ 📅 Date Picker __________________ ]     │
│  Return By    [ 📅 Date Picker __________________ ]     │
│                                                          │
│  SELECT ITEMS TO REQUEST:                                │
│  ┌─────────────────────────────────────────────────┐    │
│  │ Filter: [▼ Category]  Search: [ _____________ ] │    │
│  │ ─────────────────────────────────────────────── │    │
│  │ [✓] Ring Light (Equip.)   Avail: 2   Qty: [_2_] │    │
│  │ [ ] Tarpaulin Stand        Avail: 3   Qty: [___] │    │
│  │ [✓] HDMI Cable (Equip.)   Avail: 1   Qty: [_1_] │    │
│  │ ─────────────────────────────────────────────── │    │
│  │ Items with 🔴 status are not shown / selectable  │    │
│  └─────────────────────────────────────────────────┘    │
│                                                          │
│  Notes (optional) [ ________________________________ ]  │
│                   [ ________________________________ ]  │
│                                                          │
│       [ Cancel ]          [ Submit Request ]             │
│                                                          │
│  ℹ️ The Director will be notified by email.              │
└──────────────────────────────────────────────────────────┘
```

---

### 4.7 Borrow Request Management (Director)

```
┌──────────────────────────────────────────────────────────────────┐
│ Borrow Requests                      Filter: [▼ All ] [ 🔍 ]    │
│ ──────────────────────────────────────────────────────────────── │
│  # │ Requestor  │ Event         │ Date  │ Return │ Status  │ Act.│
│ ───┼────────────┼───────────────┼───────┼────────┼─────────┼─────│
│  1 │ J. Santos  │ Game Night    │ 11/01 │ 11/03  │ 🟡 Pend │[↗] │
│  2 │ M. Cruz    │ Team Meeting  │ 11/03 │ 11/04  │ 🟡 Pend │[↗] │
│  3 │ A. Reyes   │ Shoot         │ 10/28 │ 10/30  │ ✅ Appr │[↗] │
│  4 │ B. Lopez   │ Event         │ 10/20 │ 10/22  │ 🔴 Decl │[↗] │
│ ──────────────────────────────────────────────────────────────── │
│                                                     [1] [2] [›]  │
└──────────────────────────────────────────────────────────────────┘

REQUEST DETAIL MODAL (when [↗] clicked):
┌──────────────────────────────────────────┐
│ Request #BR-0001 — PENDING               │
│ Requestor: J. Santos   Submitted: 10/25  │
│ Event: Game Night      Date: 11/01       │
│ Return By: 11/03                         │
│ Items:                                   │
│   • Ring Light × 1  (Available)          │
│   • HDMI Cable × 1  (Available)          │
│                                          │
│ Director Notes: [ ___________________ ] │
│                 [ ___________________ ] │
│                                          │
│    [ ❌ Decline ]    [ ✅ Approve ]       │
└──────────────────────────────────────────┘
```

---

### 4.8 Member Dashboard

```
┌──────────────────────────────────────────────────────────────┐
│ [≡] StockPilot              Member: Juan Santos   [logout]   │
├──────────────────────────────────────────────────────────────┤
│  SIDEBAR              │   MAIN CONTENT                       │
│ ─────────────────     │ ──────────────────────────────────── │
│ 🏠 Dashboard           │  Welcome, Juan! 👋                   │
│ 📦 Browse Items        │                                      │
│ 📝 My Requests         │  MY ACTIVE BORROWS                   │
│ 📜 My History          │  ┌────────────────────────────────┐  │
│ 📷 Scan QR             │  │ Ring Light   — Return by 11/03 │  │
│                        │  │ Status: Borrowed  [View Detail]│  │
│                        │  └────────────────────────────────┘  │
│                        │                                      │
│                        │  MY PENDING REQUESTS                 │
│                        │  ┌────────────────────────────────┐  │
│                        │  │ #BR-0002 — Game Night — Pending│  │
│                        │  │ Submitted: 10/25   [View]      │  │
│                        │  └────────────────────────────────┘  │
│                        │                                      │
│                        │        [ + New Borrow Request ]      │
└──────────────────────────────────────────────────────────────┘
```

---

## 5. IMPLEMENTATION CHECKLIST

> Reference for the **Oct 29 – Nov 4** build phase (Laravel Foundation).

### Phase 2 Pre-Build Readiness (Confirmed in this Blueprint)

- [x] All 22 Functional Requirements finalized and numbered
- [x] All 10 Non-Functional Requirements finalized
- [x] Database schema defined (9 tables, all columns and types specified)
- [x] ERD relationships mapped
- [x] Borrower Request Workflow documented step-by-step
- [x] QR Scan Sequence documented
- [x] Email Notification triggers documented (immediate + scheduled)
- [x] UI wireframes drafted for all primary screens (8 screens)

### Laravel Setup Checklist (Next Phase)

| # | Task | Notes |
|---|---|---|
| 1 | `laravel new stockpilot` | PHP 8.2+, MySQL |
| 2 | Configure `.env` (DB, Mail, APP_URL) | Use Mailtrap for dev mail |
| 3 | Create migrations for all 9 tables | Follow schema order (users first) |
| 4 | Seed roles and admin user | `DatabaseSeeder.php` |
| 5 | Install `simplesoftwareio/simple-qrcode` | QR generation |
| 6 | Install `html5-qrcode` (npm) | Browser QR scanning |
| 7 | Implement Laravel Breeze / Fortify for auth | With role middleware |
| 8 | Build Item Registry (CRUD) | FR-04, FR-05, FR-08 |
| 9 | Build QR generation + print/download | FR-05, FR-06 |
| 10 | Build QR Scanner page | FR-07 |
| 11 | Build Borrower Request flow | FR-13 to FR-16 |
| 12 | Configure Laravel Mail + Mailable classes | FR-15 |
| 13 | Configure Laravel Scheduler for weekly digest | FR-17 |
| 14 | Implement Audit Log (Observer pattern) | FR-18 |
| 15 | Build Reports (PDF export via DomPDF) | FR-20 |

---

## APPENDIX: Asset Code Format

```
Format:  SP-{CAT}-{NNNN}
         SP   = StockPilot prefix
         CAT  = 3-letter category code
                  EQP = Equipment
                  DES = Design Materials
                  MER = Merchandise/Partnership Assets
                  OTH = Other
         NNNN = zero-padded sequential number

Examples:
  SP-EQP-0001   (Ring Light)
  SP-DES-0002   (Tarpaulin Stand)
  SP-MER-0003   (Mountain Dew Tumbler)
```

---

*Blueprint prepared: October 26, 2026 | CCC181 – Applications Development and Emerging Technologies*
*Mindanao State University – Main Campus · College of Information and Computing Sciences*

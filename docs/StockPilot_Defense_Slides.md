# StockPilot — Defense Presentation Outline
### CCC181 Capstone | MSU Main Campus | Sarimanok Esport
> **Format:** ~20 minutes presentation + Q&A | Suggested slides: 14–16

---

## SLIDE 1 — Title Slide
**Content:**
- **StockPilot**
- *Web-Based Organizational Property and Asset Management System with QR Code Tracking and Analytics*
- Submitted in partial fulfillment of the requirements for CCC181
- **Proponents:** Hadji Ismael, Zodais A. · Eza, Abdul Halim B.
- **Instructor:** Anuar Rakim
- **Organization:** Sarimanok Esport — MSU Main Campus
- Date

**Speaker Notes:**  
Good morning/afternoon. We are presenting StockPilot — a system we built to solve the actual property management problem we observed in Sarimanok Esport, our organization here at MSU.

---

## SLIDE 2 — Background / Problem Statement
**Content (use 3-bullet problem + 1 impact):**
- ❌ Property tracking done via **manual logbooks** — prone to loss and errors
- ❌ **No system for borrowing** — items lent without records, items never returned
- ❌ **No accountability** — impossible to trace who last had an item when it goes missing
- 🔴 **Impact:** Lost gaming peripherals, duplicated purchases, inefficient officers spending hours on inventory

**Speaker Notes:**  
As an active member of Sarimanok Esport, we personally experienced these problems. During events and inter-school competitions, tracking who borrowed what was entirely manual — notebooks that were lost or ignored. We designed StockPilot to address these exact pain points.

---

## SLIDE 3 — Objectives
**Content:**
**General Objective:**
> To design and develop a web-based property and asset management system for Sarimanok Esport that enables real-time tracking, QR-based identification, and structured borrowing workflows.

**Specific Objectives:**
1. Implement role-based access control with 4 user roles
2. Enable QR code generation and scanning for rapid item identification
3. Provide a structured borrow request and approval workflow with email notifications
4. Automate overdue tracking with a weekly digest notification
5. Generate reports for utilization, lost/damaged items, and custody ledger
6. Evaluate the system using ISO/IEC 25010 quality characteristics

**Speaker Notes:**  
Each specific objective maps directly to a functional requirement group in our SRD.

---

## SLIDE 4 — Technology Stack
**Content (use a 2-column layout or icon grid):**

| Layer | Technology |
|---|---|
| Backend | **Laravel 12** (PHP 8.2) |
| Frontend | **Blade Templates** + Vite + Custom CSS |
| QR Generation | **simplesoftwareio/simple-qrcode** (SVG) |
| QR Scanning | **html5-qrcode** (JavaScript, CDN) |
| Database | **SQLite** (dev) / **MySQL** (production) |
| Authentication | **Laravel Breeze** |
| Email | **Laravel Mail** + Log Driver |
| Scheduler | **Laravel Scheduler** (weekly digest) |
| Deployment | **Railway.app** |

**Speaker Notes:**  
We chose Laravel for its mature ecosystem and because it is taught in CCC181. We used SVG-based QR codes to avoid the Imagick extension dependency — a practical decision for portable PHP environments.

---

## SLIDE 5 — System Architecture
**Content (diagram with 3 layers):**

```
┌─────────────────────────────────────────┐
│              PRESENTATION LAYER          │
│    Blade Views + Vite CSS/JS            │
│    Responsive · Mobile-Friendly         │
└──────────────┬──────────────────────────┘
               │ HTTP Request / Response
┌──────────────▼──────────────────────────┐
│               APPLICATION LAYER          │
│  Routes → Middleware → Controllers       │
│  Role Middleware · CSRF · Auth          │
│  Models · Mail · Commands · Scheduler   │
└──────────────┬──────────────────────────┘
               │ Eloquent ORM
┌──────────────▼──────────────────────────┐
│                DATA LAYER                │
│   SQLite / MySQL · 9 Tables            │
│   users, items, qr_codes, borrow_requests│
│   transactions, inspections, audit_logs  │
└─────────────────────────────────────────┘
```

**Speaker Notes:**  
The system follows Laravel's MVC pattern strictly. Role-based middleware sits between the route and controller — unauthorized users are rejected before any business logic runs.

---

## SLIDE 6 — Database ERD Overview
**Content (simplified ERD — key tables only):**

```
users ──── items ──── qr_codes
  │          │
  │    borrow_requests ──── borrow_request_items ──── items
  │          │
  │    custody_transactions
  │
  └──── condition_inspections
  └──── audit_logs
  └──── email_logs
```

**Key relationships:**
- One item → one QR code (1:1)
- One borrow request → many items (1:N through pivot)
- One item → many custody transactions (1:N)
- Every action → one audit log entry (polymorphic)

**Speaker Notes:**  
Nine tables, all connected with foreign key constraints. The `audit_logs` table is polymorphic — it can log changes to any model. This gives us a complete history of every action in the system.

---

## SLIDE 7 — Key Feature: QR Code Tracking
**Content (screenshot + flow):**

📱 **QR Code Workflow:**
1. Director/Officer registers an item
2. System **auto-generates SVG QR code** encoding the item's URL
3. QR code is printed and physically attached to the item
4. Any user scans the QR with their phone camera
5. Browser opens the item's record page **instantly**

✅ No app installation required — works in any modern browser  
✅ Manual fallback via asset code input on scanner page

**Speaker Notes:**  
This is arguably the most impactful feature. During events, an officer can scan any item in seconds to see its status, custodian, and transaction history — without searching any list.

---

## SLIDE 8 — Key Feature: Borrow Request Workflow
**Content (step-by-step flow with icons):**

```
Member                Director              System
  │                       │                   │
  ├── Selects items ───────┤                   │
  ├── Sets return date     │                   │
  ├── Submits request ─────┼─── Email notif ───►
  │                       │                   │
  │               Reviews request             │
  │                       ├── Approve ─────────►── Qty decremented
  │◄── Email notif ────────┤                   │   Status updated
  │    (approved/declined) ├── Decline ─────────►── With notes
  │                       │                   │
  │   (after use)         │                   │
  ├── Return recorded ─────┼───────────────────►── Qty restored
```

**Speaker Notes:**  
Every step is logged. The Director receives an email notification immediately. The weekly scheduler emails a digest of all overdue items every Monday morning.

---

## SLIDE 9 — Key Feature: Reports & Analytics
**Content (3 report cards):**

| Report | Description | Export |
|---|---|---|
| 📊 **Utilization Report** | Items borrowed vs. available per category, borrow frequency | CSV |
| 🔴 **Lost/Damaged Report** | All items marked lost, damaged, or under maintenance | CSV |
| 📋 **Custody Ledger** | Complete transaction history filterable by date, item, user | CSV |

**Plus:** Real-time dashboard with item counts by status and category

**Speaker Notes:**  
The Adviser role is specifically designed for the faculty adviser — read-only access to all reports and audit log, so they can oversee the organization without being able to accidentally modify data.

---

## SLIDE 10 — Key Feature: Role-Based Access Control
**Content (2×2 role grid):**

| 👑 Director | 🛡 Officer |
|---|---|
| Full access | Manage items |
| Approve/decline requests | Record transactions |
| User management | Record inspections |
| All reports + audit log | View reports |

| 👤 Member | 📖 Adviser |
|---|---|
| Browse items | Read-only dashboard |
| Submit borrow requests | Read-only reports |
| View own history | Read-only audit log |

**Speaker Notes:**  
Middleware enforces these rules on every single route. If a Member tries to directly navigate to `/users/create`, they get a 403 Forbidden — not just a hidden button.

---

## SLIDE 11 — Evaluation Methodology
**Content:**

**Framework:** ISO/IEC 25010 — Software Product Quality

**Respondents:**
- 5 **Officers/Staff** (Director, Officers, Adviser) — full system evaluation
- 20 **Members** — usability and functional suitability focus

**Method:** 5-point Likert scale survey
**Interpretation:**

| Range | Description |
|---|---|
| 4.20 – 5.00 | Strongly Agree / Excellent |
| 3.40 – 4.19 | Agree / Good |
| 2.60 – 3.39 | Neutral |
| 1.80 – 2.59 | Disagree / Needs Improvement |
| 1.00 – 1.79 | Strongly Disagree |

**Acceptance Criterion:** Weighted mean ≥ 4.20 across all characteristics

**Characteristics Evaluated:**
Functional Suitability · Performance Efficiency · Usability · Reliability · Security · Maintainability

**Speaker Notes:**  
ISO/IEC 25010 is the international standard for evaluating software quality. We selected it because it is comprehensive and widely used in academic research. Our acceptance criterion of 4.20 aligns with what literature considers "strongly satisfactory."

---

## SLIDE 12 — Live Demo Plan
**Content:**

> *"Allow us to show you the system live at http://127.0.0.1:8000"*

**Demo Script (5 minutes):**
1. ➡️ Login as **Director** → show dashboard (item counts by status/category)
2. ➡️ Navigate to **Items** → show registry with search/filter
3. ➡️ Click any item → show **QR code** page → click Print
4. ➡️ Open **QR Scanner** → demonstrate camera scan redirecting to item
5. ➡️ Login as **Member** → submit a **Borrow Request** for 2 items
6. ➡️ Login as **Director** → **Approve** the request → show quantity updated
7. ➡️ Navigate to **Reports** → show Utilization Report → click Export CSV
8. ➡️ Navigate to **Audit Log** → show entries for all actions just performed

**Speaker Notes:**  
We recommend doing the demo on a mobile phone to demonstrate the QR scanning feature most impressively. The system is fully mobile-responsive.

---

## SLIDE 13 — Expected Results / Findings
**Content:**

**Expected ISO/IEC 25010 Ratings (projected):**

| Characteristic | Expected Mean | Basis |
|---|---|---|
| Functional Suitability | ≥ 4.30 | All 22 functional requirements implemented |
| Performance Efficiency | ≥ 4.20 | All pages load in < 2s locally |
| Usability | ≥ 4.25 | Role-specific nav, mobile-responsive, flash messages |
| Reliability | ≥ 4.20 | DB transactions, audit trail, 0 unhandled errors |
| Security | ≥ 4.30 | Bcrypt, CSRF, role middleware on all 54 routes |
| Maintainability | ≥ 4.00 | MVC pattern, named routes, PSR-12 |

**Overall Expected:** ≥ 4.20 (Strongly Agree)

---

## SLIDE 14 — Conclusion
**Content:**

✅ **StockPilot successfully addresses the identified problems of Sarimanok Esport:**
- Eliminates manual logbooks with a centralized digital registry
- Provides QR code tracking for instant item identification
- Implements a formal, accountable borrow request workflow
- Automates overdue notifications to reduce unreturned items
- Provides comprehensive reporting for informed decision-making

**Future Enhancements:**
- PDF export for reports
- Push notifications (PWA)
- Barcode scanner alternative
- Mobile native app (Flutter)
- Integration with Google Calendar for event-based borrowing

**Speaker Notes:**  
StockPilot is not just a capstone project — it is a production-ready system that Sarimanok Esport can adopt immediately. We have seeded it with real sample data and it is deployable to Railway at zero cost.

---

## SLIDE 15 — Acknowledgements
- **Instructor:** Anuar Rakim
- **Organization:** Sarimanok Esport Officers and Members (for evaluation)
- **Platform:** MSU Main Campus, CCC181

---

## SLIDE 16 — Q&A
> *"Thank you for listening. We are now open for questions."*

---

## 📝 Anticipated Defense Questions & Suggested Answers

**Q: Why not use a native mobile app?**
> A: The primary requirement is low-cost deployment. A web app accessible on any device browser — including mobile — meets the needs without requiring users to install anything. QR scanning works through the browser via html5-qrcode.

**Q: Why SVG for QR codes instead of PNG?**
> A: PNG requires the Imagick PHP extension which is not available in our portable PHP environment. SVG is rendered natively by all browsers, is infinitely scalable (perfect for printing), and requires no server-side image processing library.

**Q: What happens if a borrowed item is not returned?**
> A: The Laravel Scheduler sends a weekly digest email to the Director every Monday listing all overdue transactions. Additionally, the dashboard shows a real-time overdue count, and the Custody Transactions list flags overdue rows visually.

**Q: How is data integrity maintained?**
> A: Critical operations (borrow approval, condition inspections) use `DB::transaction()` to ensure atomicity. All actions are logged to the `audit_logs` table with old and new values, so any change is fully traceable.

**Q: How secure is the system?**
> A: Passwords are hashed with Bcrypt (12 rounds). All forms use CSRF tokens. Role middleware is applied on all 54 routes. In production, `APP_DEBUG=false` prevents stack traces from leaking.

**Q: Can the system scale beyond 25 users?**
> A: The current architecture supports 25 concurrent users. For larger scale, switching from SQLite to MySQL (already documented in `.env.production.example`) and adding a queue worker (already configured with `QUEUE_CONNECTION=database`) would handle higher load.

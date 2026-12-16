# StockPilot — User Manual
### Web-Based Organizational Property & Asset Management System
**Version 1.0 | CCC181 Capstone | MSU Main Campus | Sarimanok Esport**

---

## Table of Contents
1. [Getting Started](#1-getting-started)
2. [Director Guide](#2-director-guide)
3. [Officer Guide](#3-officer-guide)
4. [Member Guide](#4-member-guide)
5. [Adviser Guide](#5-adviser-guide)
6. [QR Code Scanning](#6-qr-code-scanning)
7. [Troubleshooting](#7-troubleshooting)
8. [FAQ](#8-faq)

---

## 1. Getting Started

### 1.1 System Requirements
| Item | Requirement |
|---|---|
| Browser | Chrome 100+, Firefox 100+, Safari 15+, Edge 100+ |
| Device | Desktop or mobile (camera required for QR scanning) |
| Network | Internet connection or local network access to server |

### 1.2 Accessing StockPilot
1. Open your web browser
2. Navigate to the system URL (e.g., `http://127.0.0.1:8000` for local, or the deployed URL)
3. You will be redirected to the **Login page**

### 1.3 Logging In
1. Enter your **Email address** and **Password**
2. Click **Log In**
3. You will be automatically redirected to your **role-specific dashboard**

> **Default accounts (development only):**
> | Role | Email | Password |
> |---|---|---|
> | Director | director@stockpilot.local | StockPilot2026! |
> | Officer | officer@stockpilot.local | StockPilot2026! |
> | Member | member@stockpilot.local | StockPilot2026! |
> | Adviser | adviser@stockpilot.local | StockPilot2026! |

### 1.4 Logging Out
- Click your **name** in the top-right corner of the sidebar
- Select **Log Out**

---

## 2. Director Guide

The Director has full access to all system features.

### 2.1 Dashboard
The Director dashboard shows:
- **Item counts** by status (Available, Borrowed, Under Maintenance, Lost)
- **Overdue borrowings** — items not returned past their return date
- **Recent transactions** — last 5 custody transactions
- **Pending requests** — borrow requests awaiting approval

### 2.2 Managing Items

#### Registering a New Item
1. Click **📦 Items** in the left sidebar
2. Click **+ Register Item** (top right)
3. Fill in the form:
   - **Name** — descriptive item name
   - **Category** — Equipment, Peripheral, Accessory, etc.
   - **Description** — optional details
   - **Quantity** — total number of units
   - **Location** — where the item is stored
4. Click **Register Item**
5. The system automatically:
   - Assigns a unique **Asset Code** (e.g., `SP-EQP-0001`)
   - Generates a **QR code** for the item

#### Editing an Item
1. Navigate to **Items** → click the item name
2. Click **✏ Edit** (top right)
3. Modify fields as needed, including Status
4. Click **Update Item**

#### Searching and Filtering
- Use the **Search bar** to find items by name or asset code
- Use the **Category** and **Status** dropdown filters
- Click **Filter** to apply

### 2.3 QR Code Management

#### Printing a QR Code
1. Navigate to the item detail page
2. Click **🖨 Print** in the QR Code section
3. A print-ready page opens — use your browser's print function (`Ctrl+P`)
4. Attach the printed QR code to the physical item

#### Downloading a QR Code
1. Navigate to the item detail page
2. Click **⬇ Download SVG** in the QR Code section
3. The SVG file downloads to your device

### 2.4 Approving / Declining Borrow Requests
1. Click **📋 Borrow Requests** in the sidebar
2. Click any **Pending** request to view details
3. Review the requested items, quantities, purpose, and return date
4. Click **✅ Approve** or **❌ Decline**
   - For decline, enter a reason in the **Notes** field
5. The requesting Member is automatically notified by email
6. Approved requests decrement item available quantities

### 2.5 Recording Transactions
1. Click **🔄 Transactions** → **+ Record Transaction**
2. Select:
   - **Item** and **Quantity**
   - **Transaction Type**: Borrow / Return / Assignment / Maintenance-Out / Maintenance-In / Disposal
   - **From / To User** (as applicable)
   - **Transaction Date**
   - **Condition After** and **Notes**
3. Click **Record Transaction**

### 2.6 Managing Users
1. Click **👥 Users** in the sidebar
2. View all registered accounts

#### Creating a New User
1. Click **+ Add User**
2. Fill in Name, Email, Role, and Password
3. Click **Create User**

#### Editing a User
1. Click **Edit** next to the user
2. Update name, email, or role
3. Click **Update User**

#### Activating / Deactivating an Account
1. Click **Toggle Active** next to the user
2. Inactive users **cannot log in**

### 2.7 Recording Inspections
1. Navigate to an item's detail page
2. Click **🔍 Record Inspection**
3. Select:
   - **Inspection Date**
   - **Condition Result**: Good, Fair, Damaged, Lost, Under Maintenance, Unavailable
   - **Notes**
4. Click **Save Inspection**
5. If the result is Damaged/Lost/Under Maintenance/Unavailable, the item status **updates automatically**

### 2.8 Reports
1. Click **📊 Reports** in the sidebar
2. Choose a report:
   - **Utilization Report** — item usage frequency and availability
   - **Lost/Damaged Report** — items in poor condition
   - **Custody Ledger** — complete transaction history
3. Apply date/filter options
4. Click **Export CSV** to download the report

### 2.9 Audit Log
1. Click **🗒 Audit Log** in the sidebar
2. Browse all system actions with timestamps, actors, and before/after values
3. Use the search/filter bar to find specific events

---

## 3. Officer Guide

Officers can manage items and record transactions but cannot manage users or approve borrow requests.

### 3.1 What Officers Can Do
- ✅ Register and edit items
- ✅ View and generate QR codes
- ✅ Record custody transactions
- ✅ Record condition inspections
- ✅ View borrow requests (read-only)
- ✅ View reports
- ❌ Cannot approve/decline borrow requests (Director only)
- ❌ Cannot manage user accounts (Director only)

### 3.2 Registering Items
Same as Director — see **Section 2.2**.

### 3.3 Recording Returns
1. Click **🔄 Transactions** → find the active borrow transaction
2. Click **Record Return** (from the transaction detail page)
3. Fill in return date, condition after return, and notes
4. Click **Record Return**
5. Item available quantity is automatically restored

---

## 4. Member Guide

Members can browse items and submit borrow requests.

### 4.1 Dashboard
The Member dashboard shows:
- **Available items** count
- **Your active requests** (pending, approved, overdue)
- **Your borrowing history**

### 4.2 Browsing Items
1. Click **📦 Items** in the sidebar
2. Browse the item registry
3. Use **Search** and **Category/Status** filters
4. Click any item to view full details including:
   - Current availability
   - Description and location
   - QR code (for reference)

### 4.3 Submitting a Borrow Request
1. Click **📋 Borrow Requests** → **+ New Request**
2. Fill in:
   - **Purpose / Event** — why you need the items
   - **Expected Return Date** — when you will return them
3. Under **Items to Borrow**:
   - Check the checkbox next to each item you need
   - Enter the **Quantity** for each selected item
   - ⚠️ You can only request items that are **Available** and in sufficient quantity
4. Click **Submit Request**
5. The Director is automatically notified by email

### 4.4 Tracking Your Requests
1. Click **📋 Borrow Requests**
2. Your requests are listed with their current status:
   - 🟡 **Pending** — waiting for Director approval
   - ✅ **Approved** — approved; coordinate with an officer for actual pickup
   - ❌ **Declined** — see the notes for the reason
   - ↩ **Returned** — completed

### 4.5 Viewing Borrowing History
- Click any of your requests to see full details including approval notes and item list

---

## 5. Adviser Guide

The Adviser has **read-only** access. No data can be created, edited, or deleted.

### 5.1 What Advisers Can Access
- ✅ Dashboard (summary statistics)
- ✅ Item Registry (view only)
- ✅ Borrow Requests (view only)
- ✅ Transactions (view only)
- ✅ All 3 Reports + CSV export
- ✅ Audit Log
- ❌ Cannot register/edit items
- ❌ Cannot approve requests
- ❌ Cannot record transactions or inspections
- ❌ Cannot manage users

### 5.2 Accessing Reports
1. Click **📊 Reports** in the sidebar
2. Select a report type
3. Apply filters if needed
4. Click **Export CSV** for offline analysis

---

## 6. QR Code Scanning

### 6.1 Scanning with a Camera
1. Click **📷 Scan QR** in the sidebar (available to all roles)
2. Allow browser access to your camera when prompted
3. Point your camera at the QR code on the item
4. The system will automatically read the code and redirect you to that item's page

> **Tip:** Works best in good lighting. Hold the camera steady 15–30cm from the QR code.

### 6.2 Manual Fallback (No Camera)
1. On the scanner page, scroll down to the **Manual Entry** section
2. Type the item's **Asset Code** (e.g., `SP-EQP-0001`)
3. Click **Go to Item**

### 6.3 QR Code Requirements for Printing
- Print on white paper / label sticker
- Minimum print size: 3cm × 3cm
- Laminate if attaching to items exposed to moisture/dust
- Place the QR code and the printed Asset Code text together for redundancy

---

## 7. Troubleshooting

| Problem | Solution |
|---|---|
| **Cannot log in** | Check email/password. Contact Director to verify your account is Active |
| **"403 Forbidden" error** | You don't have permission for that action. Contact Director |
| **QR scanner shows blank/black screen** | Allow camera permission in browser settings. Try refreshing |
| **QR code not generating** | Go to the item's QR page to trigger generation. Contact officer if error persists |
| **Borrow request submit button grayed out** | No items selected, or selected quantities exceed available stock |
| **Item status not updating** | Run a condition inspection — status updates automatically on inspection |
| **Email notification not received** | In development mode, emails are logged to file (not actually sent). Ask Director to check the system |
| **Page loads slowly** | Check internet connection. Try refreshing (`Ctrl+R`) |

---

## 8. FAQ

**Q: Can I borrow an item that is "Under Maintenance"?**
> No. Items with status Under Maintenance, Lost, or Unavailable do not appear as available in the borrow request form.

**Q: How do I know when my borrow request is approved?**
> You will receive an email notification. Also check the Borrow Requests page — the status will change from "Pending" to "Approved."

**Q: Can I cancel a borrow request after submitting?**
> Currently, you cannot cancel a request yourself. Contact the Director or an Officer to decline it on your behalf.

**Q: What happens if I return an item damaged?**
> The Officer recording the return will note the condition. They or the Director can then record a Condition Inspection — if marked "Damaged," the item status automatically changes to "Under Maintenance."

**Q: Where is my borrowing history?**
> Click Borrow Requests in the sidebar — all your requests (past and present) are listed there.

**Q: Can I scan a QR code without internet?**
> The QR scanner needs to load the browser page, which requires a connection to the server. However, if the server is on a local network, you only need to be on that network — no public internet needed.

**Q: Who receives the weekly overdue email?**
> The weekly digest is sent to the Director's email address every Monday (when the scheduler is running).

---

*StockPilot User Manual v1.0 | Prepared for Sarimanok Esport | MSU Main Campus | CCC181*

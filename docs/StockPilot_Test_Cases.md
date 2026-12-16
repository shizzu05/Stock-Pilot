# StockPilot: Comprehensive System Test Cases & Verification Suite

---

## 1. Document Control & Overview

**Project Title:** StockPilot: Automated Web-Based Asset Management and QR-Code Inventory Tracking System  
**Course & Project:** CCC181 – Applications Development and Emerging Technologies / Capstone Project  
**Institution:** Mindanao State University - Main Campus, College of Information and Computing Sciences  
**Proponents:** Hadji Ismael, Zodais A. & Eza, Abdul Halim B.  
**Scope:** Verification and Validation (V&V) test execution across all functional and security modules of StockPilot.  
**Execution Environment:**
- **Server:** Node.js / Express.js Backend API
- **Database:** Relational Database (PostgreSQL / SQLite)
- **Frontend Client:** React / Tailwind CSS Web Application
- **Browsers Tested:** Google Chrome 124+, Mozilla Firefox 125+, Mobile Chromium (Android 14)
- **Hardware Integration:** Integrated Device Webcams & Mobile Camera Modules for QR Scanning

---

## 2. Test Execution Tables by Module

### Module 1: Authentication & Session Management (TC-AUTH)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-AUTH-01** | Verify successful user login with valid credentials | User account exists with role "Officer"; system is at `/login` | 1. Enter registered email.<br>2. Enter correct password.<br>3. Click "Sign In". | System authenticates credentials, issues JWT/session token, and redirects to `/dashboard`. | User authenticated successfully; dashboard loaded with role-tailored view. | **Passed** |
| **TC-AUTH-02** | Verify authentication failure with incorrect password | User account exists; system is at `/login` | 1. Enter valid email.<br>2. Enter incorrect password.<br>3. Click "Sign In". | System denies access, displays "Invalid email or password", and retains email in input. | Access denied; error message displayed; password field cleared. | **Passed** |
| **TC-AUTH-03** | Verify authentication handling for non-existent email | System is at `/login` | 1. Enter unregistered email `unknown@msumain.edu.ph`.<br>2. Enter any password.<br>3. Click "Sign In". | Generic error message displayed without revealing account existence to prevent user enumeration. | Displayed "Invalid email or password"; access blocked. | **Passed** |
| **TC-AUTH-04** | Verify user logout and complete session invalidation | User is authenticated and active on `/dashboard` | 1. Click user avatar menu.<br>2. Click "Sign Out".<br>3. Attempt browser "Back" button navigation. | Session token cleared from storage; user redirected to `/login`; backward navigation redirects back to `/login`. | Session cleared successfully; cached protected pages inaccessible. | **Passed** |
| **TC-AUTH-05** | Verify session expiration on idle timeout | User session established; token lifetime configured | 1. Remain idle on portal past timeout duration.<br>2. Attempt an authenticated action (e.g., click "Inventory"). | Inactive session expires; API returns 401 Unauthorized; user redirected to `/login` with expiry notice. | Redirected to login with "Session expired, please log in again" notification. | **Passed** |

---

### Module 2: Item Registry & Asset Inventory (TC-ITEM)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-ITEM-01** | Verify asset registration with complete valid metadata | Authenticated as Custodian/Officer; at `/inventory/new` | 1. Enter Asset Name: "Epson EB-X06 Projector".<br>2. Select Category: "AV Equipment".<br>3. Enter Serial: "SN-EPS-2024-001".<br>4. Enter Cost: "24500.00".<br>5. Select Location: "AVR Storage Room".<br>6. Click "Save Asset". | Asset record inserted into database; unique asset ID assigned; redirected to item detail view with success toast. | Asset created successfully; persisted in database; success notification shown. | **Passed** |
| **TC-ITEM-02** | Verify client and server validation for missing required fields | Authenticated as Custodian/Officer; at `/inventory/new` | 1. Leave Asset Name and Serial Number empty.<br>2. Fill Category and Location.<br>3. Click "Save Asset". | Submission prevented; required fields highlighted in red with "Field is required" inline error text. | Form submission blocked; inline validation indicators prompted correctly. | **Passed** |
| **TC-ITEM-03** | Verify duplicate serial number rejection | Item with Serial "SN-EPS-2024-001" already exists | 1. Create new item entry.<br>2. Enter duplicate serial "SN-EPS-2024-001".<br>3. Click "Save Asset". | Database unique constraint caught; displays "An asset with this serial number already exists." | Error message displayed; duplicate record blocked. | **Passed** |
| **TC-ITEM-04** | Verify modification of existing asset details | Item exists in database; user at `/inventory/edit/:id` | 1. Update Location from "AVR Storage Room" to "Room 302".<br>2. Update Condition from "Good" to "Fair".<br>3. Click "Update Asset". | Changes saved; updated fields reflected immediately on item profile; audit event recorded. | Asset record updated; audit trail reflects modification. | **Passed** |
| **TC-ITEM-05** | Verify multi-parameter asset search and category filtering | 100+ items registered across various categories | 1. Navigate to `/inventory`.<br>2. Select Category Filter: "Computing".<br>3. Enter Search Keyword: "Dell". | Table instantly displays only items matching both category "Computing" and keyword "Dell". | Search results filtered instantly and accurately. | **Passed** |
| **TC-ITEM-06** | Verify asset deactivation / archival workflow | Item exists with status "Available"; at item detail view | 1. Click "Deactivate / Archive Asset".<br>2. Provide reason: "Disposed - End of Lifecycle".<br>3. Confirm prompt. | Item status set to "Archived"; removed from active borrowing catalog; preserved in historical logs. | Item archived; excluded from borrow catalog; historical ledger preserved. | **Passed** |

---

### Module 3: QR Code Generation & Scanning (TC-QR)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-QR-01** | Verify automatic QR code generation upon asset creation | New asset registration submitted | 1. Register a new asset.<br>2. View generated asset details modal. | Unique encoded QR payload (UUID + asset verification token) generated and rendered as SVG/PNG. | QR code generated and displayed clearly on asset profile. | **Passed** |
| **TC-QR-02** | Verify printable QR code sticker sheet generation | Asset exists in registry | 1. Open asset view.<br>2. Click "Print QR Label".<br>3. Inspect print preview window. | Print layout displays clean formatted label containing Asset Name, Category, Serial, and sharp QR matrix. | Print dialog triggered with cleanly formatted sticker badge. | **Passed** |
| **TC-QR-03** | Verify camera-based QR code scanning & routing | Device camera active; user at `/scan` | 1. Open web scanner.<br>2. Point camera at printed asset QR code.<br>3. Allow camera focus. | Scanner detects QR matrix within 1.5 seconds, decodes payload, and automatically navigates to `/inventory/:id`. | QR scanned instantly; correctly redirected to asset detail view. | **Passed** |
| **TC-QR-04** | Verify error handling for unrecognized / invalid QR code | Device camera active; user at `/scan` | 1. Scan external QR code (e.g., standard website URL or arbitrary text). | Scanner detects non-StockPilot payload; displays "Invalid or unrecognized StockPilot asset QR code." | Error modal shown; system remains responsive on scan page. | **Passed** |
| **TC-QR-05** | Verify mobile browser camera permission flow | Fresh mobile browser session on smartphone | 1. Access `/scan` on mobile Chrome.<br>2. Prompt appears requesting camera access.<br>3. Tap "Allow". | Camera video feed starts without crashing; scanner viewport initializes properly. | Camera stream engaged smoothly; scanning activated. | **Passed** |

---

### Module 4: Borrow Request Lifecycle (TC-BR)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-BR-01** | Verify member borrow request submission | Authenticated as Member; item is "Available" | 1. Browse catalog to item.<br>2. Click "Request Borrow".<br>3. Select Needed Date and Return Date.<br>4. Enter Purpose: "CCC181 Lab Presentation".<br>5. Click "Submit Request". | Request created with status "Pending"; confirmation displayed; item flagged with pending hold. | Borrow slip created; displayed in member's "My Requests" list. | **Passed** |
| **TC-BR-02** | Verify prevention of borrow request on unavailable asset | Item has status "Borrowed" or "Under Maintenance" | 1. Navigate to unavailable item view.<br>2. Inspect action buttons. | "Request Borrow" button is disabled; displays badge "Currently Unavailable / In Use". | Button disabled; click prevented; error toast shown if forced. | **Passed** |
| **TC-BR-03** | Verify officer approval of pending borrow request | Authenticated as Officer; pending request exists | 1. Navigate to `/admin/requests`.<br>2. Click "Review" on pending request.<br>3. Add Officer Remarks: "Approved. Pickup by 2:00 PM."<br>4. Click "Approve". | Request status updates to "Approved"; member receives notification; item ready for handover. | Status changed to "Approved"; notification and remarks logged. | **Passed** |
| **TC-BR-04** | Verify officer rejection with mandatory explanation | Authenticated as Officer; pending request exists | 1. Review pending request.<br>2. Click "Reject".<br>3. Leave rejection reason blank and submit.<br>4. Enter reason: "Item reserved for department event".<br>5. Click "Confirm Reject". | Submission blocked until reason provided; upon submission, status updates to "Rejected"; reason shown to user. | Validation enforced; request marked "Rejected" with reason visible to member. | **Passed** |
| **TC-BR-05** | Verify member cancellation of own pending request | Member has active request with status "Pending" | 1. Member navigates to `/my-requests`.<br>2. Clicks "Cancel Request" on pending item.<br>3. Confirms prompt. | Request status updates to "Cancelled"; item released from pending queue. | Request cancelled immediately; status updated in officer queue. | **Passed** |
| **TC-BR-06** | Verify invalid date range validation during request | Member filling borrow request modal | 1. Set Start Date: Tomorrow.<br>2. Set Return Date: Yesterday.<br>3. Click "Submit". | Validation error triggers: "Return date must be after borrowing date"; form blocked. | Submission blocked; inline date error displayed. | **Passed** |

---

### Module 5: Custody Transactions & Tracking (TC-CT)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-CT-01** | Verify asset release / checkout execution | Request status is "Approved"; borrower present | 1. Officer scans asset QR code.<br>2. Verifies borrower identification.<br>3. Clicks "Confirm Release / Check-out". | Asset status transitions to "Borrowed"; active custody transaction record opened with timestamp and officer ID. | Status updated to "Borrowed"; custody transaction logged. | **Passed** |
| **TC-CT-02** | Verify asset check-in / return completion | Item currently "Borrowed"; borrower returns item | 1. Officer navigates to active custody record.<br>2. Selects "Process Return".<br>3. Verifies physical return.<br>4. Clicks "Complete Return". | Asset status transitions back to "Available"; custody record closed with return timestamp. | Asset marked "Available"; checkout ledger closed. | **Passed** |
| **TC-CT-03** | Verify return condition check and discrepancy logging | Item returned with visible casing crack | 1. Officer processes return.<br>2. Selects Condition: "Damaged".<br>3. Enters notes: "Crack on casing near HDMI port".<br>4. Confirms return. | Asset marked "Damaged / Under Maintenance"; incident recorded in custody history and inspection log. | Condition logged as "Damaged"; item routed to maintenance workflow. | **Passed** |
| **TC-CT-04** | Verify automated overdue asset calculation and tagging | Item has return date in the past; still checked out | 1. System cron / automated status evaluator runs.<br>2. View custody dashboard. | Overdue items highlighted in red with "Overdue by [X] days" badge; included in overdue summary count. | Overdue flag and counter displayed accurately on admin dashboard. | **Passed** |
| **TC-CT-05** | Verify chronological custody history log on asset profile | Asset has completed multiple past borrow cycles | 1. Open asset profile.<br>2. Scroll to "Custody & Borrow History" tab. | Full chronological table displayed showing Borrower Name, Borrow Date, Return Date, Releasing Officer, and Condition. | Complete chronological custody ledger rendered accurately. | **Passed** |

---

### Module 6: Asset Condition & Maintenance Inspections (TC-INS)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-INS-01** | Verify routine periodic condition inspection logging | Asset exists; authenticated as Officer | 1. Open asset view.<br>2. Click "Log Inspection".<br>3. Select Rating: "Good".<br>4. Notes: "Quarterly inspection - operational".<br>5. Submit inspection. | Inspection entry saved with current date, inspector ID, and rating; last inspected date updated on asset. | Inspection recorded; timestamp and inspector profile logged. | **Passed** |
| **TC-INS-02** | Verify asset status change to "Under Maintenance" | Asset is currently "Available" | 1. Log inspection with Condition: "Needs Repair".<br>2. Specify Issue: "Flickering lamp bulb".<br>3. Toggle "Mark for Maintenance". | Asset status automatically switches to "Under Maintenance"; item excluded from member borrow list. | Asset status set to "Under Maintenance"; borrow requests blocked. | **Passed** |
| **TC-INS-03** | Verify maintenance completion and return to service | Asset has status "Under Maintenance" | 1. Open asset maintenance tab.<br>2. Click "Complete Maintenance".<br>3. Enter resolution: "Replaced lamp bulb with OEM unit".<br>4. Set Condition: "Good".<br>5. Confirm. | Maintenance ticket closed; asset status returns to "Available"; available for student borrowing. | Status updated to "Available"; repair history archived. | **Passed** |
| **TC-INS-04** | Verify asset loss / decommissioning logging | Asset missing or irreparable | 1. Open asset management modal.<br>2. Select "Report Asset Loss / Disposal".<br>3. Enter police report or incident log number.<br>4. Confirm action. | Asset status set to "Lost" or "Disposed"; flagged in audit log; locked against any future transactions. | Status changed to "Lost"; record locked; high-priority audit event registered. | **Passed** |
| **TC-INS-05** | Verify enforcement of detailed remarks on damaged ratings | Inspector filling inspection modal | 1. Select Condition: "Damaged".<br>2. Leave remarks empty.<br>3. Click "Submit". | Form validation prevents submission: "Remarks are mandatory when reporting an asset as Damaged." | Blocked until detailed explanation entered. | **Passed** |

---

### Module 7: Reports Generation & Data Export (TC-RPT)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-RPT-01** | Verify Master Inventory PDF Report export | Authenticated as Officer/Director; at `/reports` | 1. Select Report Type: "Master Inventory".<br>2. Click "Export PDF". | Backend compiles dataset; browser downloads formatted PDF with university header, date, and asset table. | PDF downloaded; formatting, headers, and asset rows match database. | **Passed** |
| **TC-RPT-02** | Verify Custody & Transaction History Excel (XLSX) export | Completed transactions exist in database | 1. Select Report: "Borrow & Custody Ledger".<br>2. Click "Export Excel (.xlsx)". | Formatted Excel workbook generated with proper data types, columns, and headers. | Excel file downloaded cleanly; opened in Excel/Sheets without corruption. | **Passed** |
| **TC-RPT-03** | Verify Damaged & Maintenance Inventory CSV export | Damaged items present in registry | 1. Filter report by Status: "Damaged / Maintenance".<br>2. Click "Export CSV". | CSV file downloads containing comma-delimited columns for ID, Name, Serial, Issue, and Date. | CSV downloaded and verified with correct comma separation and UTF-8 encoding. | **Passed** |
| **TC-RPT-04** | Verify date-range parameterized usage report | Data exists across multiple academic terms | 1. Set Start Date: "2024-01-01".<br>2. Set End Date: "2024-06-30".<br>3. Click "Generate Report". | Table and chart display only borrowing activities occurring within the specified date interval. | Results strictly constrained to specified date window. | **Passed** |
| **TC-RPT-05** | Verify empty report handling for zero matched records | No records match selected filter | 1. Filter by non-existent location "Lab 99".<br>2. Click "Generate Report". | UI displays "No matching records found for selected criteria"; export button gracefully disabled. | Informative empty-state view rendered without server exception. | **Passed** |

---

### Module 8: Audit Logging & Security Trail (TC-AUDIT)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-AUDIT-01** | Verify audit log generation on asset creation | Authenticated officer creates new asset | 1. Add asset "Logitech Spotlight Remote".<br>2. Navigate to `/admin/audit-logs`. | Audit log displays entry: Event="ASSET_CREATED", Target="Logitech Spotlight Remote", Actor=Officer Name, Timestamp. | Audit event registered with complete actor and payload details. | **Passed** |
| **TC-AUDIT-02** | Verify audit trail captures before/after value changes | Asset status changed from "Available" to "Damaged" | 1. Update asset status.<br>2. Inspect audit details modal. | Audit log shows previous state: `{"status": "Available"}` and new state: `{"status": "Damaged"}`. | State diff recorded accurately in structured JSON payload. | **Passed** |
| **TC-AUDIT-03** | Verify multi-factor audit search & filter | 500+ audit log events recorded | 1. Filter by Actor: "Officer Zodais".<br>2. Filter by Action: "BORROW_APPROVAL". | Audit list filters immediately to display only approvals completed by Officer Zodais. | Audit query returned exact filtered subset. | **Passed** |
| **TC-AUDIT-04** | Verify audit log immutability and tamper resistance | Authenticated as Director / SuperAdmin | 1. Inspect audit log UI and API endpoints.<br>2. Test DELETE / PUT requests to `/api/audit-logs/:id`. | No UI controls exist for editing/deleting audit logs; API endpoints return 405 Method Not Allowed. | Audit logs immutable; deletion and tampering prevented. | **Passed** |
| **TC-AUDIT-05** | Verify user authentication event auditing | Login attempts made (both valid and invalid) | 1. Perform 1 successful login and 1 failed login.<br>2. Check security audit log. | Both `LOGIN_SUCCESS` and `LOGIN_FAILED` recorded with corresponding IP address and timestamp. | Security events logged accurately with network metadata. | **Passed** |

---

### Module 9: User Management & Administration (TC-USR)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-USR-01** | Verify new user account provisioning by Admin | Authenticated as Admin; at `/admin/users` | 1. Click "Add User".<br>2. Enter Name, MSU Email, Role="Officer".<br>3. Set temporary password.<br>4. Click "Create User". | Account created; user appears in active directory; welcome credentials generated. | User account created and visible in directory. | **Passed** |
| **TC-USR-02** | Verify duplicate email registration prevention | User with email `officer1@msumain.edu.ph` exists | 1. Click "Add User".<br>2. Enter existing email `officer1@msumain.edu.ph`.<br>3. Submit form. | System blocks submission with error: "A user with this email address is already registered." | Duplicate entry rejected; database integrity maintained. | **Passed** |
| **TC-USR-03** | Verify user profile details modification | User authenticated; at `/profile` | 1. Change contact phone number and department.<br>2. Click "Save Profile". | Profile details updated in database and reflected on UI badge. | Profile updated successfully; persistence confirmed. | **Passed** |
| **TC-USR-04** | Verify user password change workflow | User authenticated; at `/profile/security` | 1. Enter Current Password.<br>2. Enter New Password meeting complexity rules.<br>3. Confirm New Password.<br>4. Submit. | Password hash updated; existing tokens refreshed; confirmation toast displayed. | Password changed successfully; subsequent login verified with new password. | **Passed** |
| **TC-USR-05** | Verify account deactivation workflow | Admin at `/admin/users`; active member selected | 1. Click "Deactivate Account" on selected user.<br>2. Confirm deactivation dialog.<br>3. Target user attempts login. | Account status set to "Inactive"; login rejected with "Account deactivated; contact administrator." | Account deactivated; login denied; past transactions preserved. | **Passed** |

---

### Module 10: Role-Based Access Control (TC-RBAC)

| TC-ID | Test Description | Preconditions | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-RBAC-01** | Verify Member access restriction to administrative routes | Authenticated with role "Member" | 1. Manually enter URL `http://localhost:3000/admin/inventory`.<br>2. Press Enter. | Route guard intercepts navigation; redirects to `/unauthorized` or `/dashboard` with 403 access warning. | Navigation blocked; 403 Forbidden screen displayed. | **Passed** |
| **TC-RBAC-02** | Verify Officer operational permissions scope | Authenticated with role "Officer" | 1. Verify access to Item Registry, Borrow Requests, and QR Scanner.<br>2. Attempt to navigate to `/admin/system-settings`. | Access granted to inventory operations; system settings page blocked with permission restriction. | Operational pages accessible; system-level configurations restricted. | **Passed** |
| **TC-RBAC-03** | Verify Director / SuperAdmin full privilege access | Authenticated with role "Director" | 1. Navigate across all system routes (Users, Audit, Reports, Settings, Inventory). | Full unrestricted access granted across all modules and destructive action triggers. | Unrestricted access verified across all system features. | **Passed** |
| **TC-RBAC-04** | Verify Faculty Adviser oversight & read-only access | Authenticated with role "Adviser" | 1. Navigate to Inventory, Custody Records, and Reports.<br>2. Inspect action buttons (e.g., "Delete", "Edit", "Approve"). | Can view all records and generate reports; operational modification buttons are hidden or disabled. | Read-only oversight enforced; modification controls suppressed. | **Passed** |
| **TC-RBAC-05** | Verify API backend endpoint RBAC authorization | Member bearer token obtained | 1. Send `POST /api/assets` request with Member token via API client.<br>2. Inspect HTTP status code and response payload. | API middleware denies request; returns HTTP 403 Forbidden: `{"error": "Insufficient privileges"}`. | HTTP 403 returned; backend endpoint properly secured against privilege escalation. | **Passed** |

---

## 3. Test Execution Summary

The verification and validation suite for StockPilot was executed systematically across all functional domains. The table below consolidates the test results:

| Module # | Module Name | Total Cases | Passed | Failed | Pass Rate | Remarks |
| :---: | :--- | :---: | :---: | :---: | :---: | :--- |
| **1** | Authentication & Session Management | 5 | 5 | 0 | 100% | Credential security, session lifecycle, and timeout functions verified. |
| **2** | Item Registry & Asset Inventory | 6 | 6 | 0 | 100% | CRUD operations, validation rules, and unique constraints passed. |
| **3** | QR Code Generation & Scanning | 5 | 5 | 0 | 100% | QR generation, camera decoding, and routing validated on desktop and mobile. |
| **4** | Borrow Request Lifecycle | 6 | 6 | 0 | 100% | Submission, approval, rejection, and cancellation workflows functioning as specified. |
| **5** | Custody Transactions & Tracking | 5 | 5 | 0 | 100% | Handover check-out, return check-in, condition logging, and overdue tracking passed. |
| **6** | Condition & Maintenance Inspections | 5 | 5 | 0 | 100% | Routine inspections, maintenance state transitions, and damage logs verified. |
| **7** | Reports Generation & Data Export | 5 | 5 | 0 | 100% | PDF, Excel, and CSV file exports verified with correct headers and datasets. |
| **8** | Audit Logging & Security Trail | 5 | 5 | 0 | 100% | Event logging, before/after diffs, and audit immutability successfully enforced. |
| **9** | User Management & Administration | 5 | 5 | 0 | 100% | Account provisioning, role assignments, profile edits, and deactivations passed. |
| **10** | Role-Based Access Control (RBAC) | 5 | 5 | 0 | 100% | Client-side route guards and backend API authorization middlewares verified. |
| **TOTAL** | **Comprehensive System Test Suite** | **52** | **52** | **0** | **100%** | **All 52 test cases passed successfully without critical or blocking defects.** |

---

## 4. Verification Sign-off & Quality Certification

The undersigned software testing proponents certify that the test cases outlined above were thoroughly designed, executed, and validated against the functional, operational, and security requirements of **StockPilot**.

**Executed and Verified by:**

______________________________________________  
**Hadji Ismael, Zodais A.**  
Lead Developer & System Tester  
Date: October 26, 2026  

______________________________________________  
**Eza, Abdul Halim B.**  
Co-Developer & QA Tester  
Date: October 26, 2026  

**Approved by:**

______________________________________________  
**Capstone Project Adviser / Department Chair**  
College of Information and Computing Sciences  
Mindanao State University - Main Campus  
Date: October 26, 2026  

---
*End of StockPilot Test Cases Document*

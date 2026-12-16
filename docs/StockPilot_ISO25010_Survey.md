# StockPilot: ISO/IEC 25010 Software Quality Evaluation Instrument

---

## Cover Page

**Mindanao State University - Main Campus**  
**College of Information and Computing Sciences**  
**Department of Computer Science**  
*Marawi City, Lanao del Sur, Philippines*

### Capstone Project Evaluation Instrument
**Course:** CCC181 – Applications Development and Emerging Technologies / Capstone Project  
**System Title:** **StockPilot: An Automated Web-Based Asset Management and QR-Code Inventory Tracking System**  
**Proponents:**
- **Hadji Ismael, Zodais A.**
- **Eza, Abdul Halim B.**

**Target System Description:**  
StockPilot is a centralized web-based asset management and tracking solution designed to modernize property custodianship, item indexing, QR-code labeling and scanning, member borrow requests, custody check-in/check-out tracking, periodic asset inspections, immutable audit logging, and automated reporting for university academic departments and student organizations.

---

## 1. Evaluation Overview and Objectives

This evaluation instrument is designed to empirically assess the software quality of **StockPilot** in accordance with the international software engineering standard **ISO/IEC 25010: Systems and Software Quality Requirements and Evaluation (SQuaRE)**. 

The evaluation gathers feedback from two critical stakeholder groups:
1. **Administrative Staff & Officers (N = 5):** Comprising the Department Director, Property Custodians, Organization Officers, and Faculty Adviser who oversee administrative, inventory control, audit, and security operations.
2. **General Members & Students (N = 20):** Comprising end-users who browse inventories, file borrow requests, inspect asset statuses, and complete custody returns.

---

## 2. General Instructions for Respondents

Dear Respondent,

Thank you for participating in the software quality evaluation of **StockPilot**. Please evaluate the system based on your hands-on interaction and operational experience. 

Read each indicator statement carefully and evaluate the degree of your agreement using the 5-point Likert Scale provided below. Place a check mark ($\checkmark$) in the column corresponding to your rating:

| Scale Rating | Symbol | Qualitative Description | Operational Definition |
| :---: | :---: | :--- | :--- |
| **5** | **SA** | **Strongly Agree** | The feature/capability is exceptional, flawless, and exceeds expectations. |
| **4** | **A** | **Agree** | The feature/capability meets requirements effectively with negligible friction. |
| **3** | **N** | **Neutral** | The feature/capability is satisfactory and acceptable, but possesses room for refinement. |
| **2** | **D** | **Disagree** | The feature/capability is inadequate, inconsistent, or lacks key usability. |
| **1** | **SD** | **Strongly Disagree** | The feature/capability is defective, missing, or fails to meet functional standards. |

---

## 3. Demographic Profile of the Respondent

Please provide the following general information for statistical classification and sample stratification:

1. **Full Name (Optional):** ____________________________________________________
2. **Institutional Role:**
   - [ ] Department Director / Chairperson
   - [ ] Property Custodian / Administrative Officer
   - [ ] Faculty Adviser / Committee Lead
   - [ ] Student Organization Officer
   - [ ] General Member / Student End-User
3. **Academic Year Level (if applicable):**
   - [ ] 1st Year Undergraduate
   - [ ] 2nd Year Undergraduate
   - [ ] 3rd Year Undergraduate
   - [ ] 4th / 5th Year Undergraduate
   - [ ] Graduate School / Faculty / Non-Academic Staff
4. **Estimated Frequency of Tech Device / Web Application Usage per Day:**
   - [ ] Less than 1 hour daily
   - [ ] 1 to 3 hours daily
   - [ ] 4 to 6 hours daily
   - [ ] More than 6 hours daily
5. **Primary Device Used to Access StockPilot:**
   - [ ] Desktop / Laptop PC (Windows / macOS / Linux)
   - [ ] Tablet (iPadOS / Android)
   - [ ] Smartphone (iOS / Android)

---

## 4. Weighted Mean Interpretation and Grading Scale

The quantitative ratings obtained from the Likert scale are processed using weighted arithmetic means. Descriptive equivalence is established using the standard statistical range intervals shown below:

| Range / Interval | Scale Value | Descriptive Rating | Verbal Interpretation |
| :---: | :---: | :--- | :--- |
| **4.20 – 5.00** | 5 | **Strongly Agree (SA)** | **Very High Quality / Excellent:** System fully conforms to standard criteria without notable deficiencies. |
| **3.40 – 4.19** | 4 | **Agree (A)** | **High Quality / Good:** System satisfies the standard operational criteria with minor cosmetic adjustments. |
| **2.60 – 3.39** | 3 | **Neutral (N)** | **Moderate Quality / Acceptable:** System demonstrates baseline functionality; enhancements are recommended. |
| **1.80 – 2.59** | 2 | **Disagree (D)** | **Low Quality / Poor:** System fails to satisfy essential quality benchmarks; structural revision required. |
| **1.00 – 1.79** | 1 | **Strongly Disagree (SD)** | **Very Low Quality / Unacceptable:** System is non-functional, unstable, or completely fails the quality benchmark. |

---

## 5. Statistical Computation Formula

The evaluation applies standard weighted mean calculations across each indicator, sub-characteristic, and overall quality characteristic:

### 1. Weighted Mean ($\bar{x}$) for an Individual Indicator:
$$\bar{x} = \frac{\sum_{i=1}^{k} (f_i \cdot w_i)}{N} = \frac{5(f_5) + 4(f_4) + 3(f_3) + 2(f_2) + 1(f_1)}{N}$$

Where:
- $\bar{x}$ = Weighted Mean of the item
- $f_i$ = Frequency of respondents who selected scale rating $w_i$
- $w_i$ = Numerical weight assigned to each Likert scale option ($w \in \{1, 2, 3, 4, 5\}$)
- $N$ = Total number of respondents for the questionnaire ($N = \sum f_i$)

### 2. Characteristic Mean ($\bar{X}_C$):
$$\bar{X}_C = \frac{\sum_{j=1}^{m} \bar{x}_j}{m}$$

Where:
- $\bar{X}_C$ = Composite mean score for a specific ISO/IEC 25010 characteristic
- $\bar{x}_j$ = Weighted mean of indicator $j$
- $m$ = Number of indicators within the characteristic (e.g., $m = 5$)

### 3. Overall Composite Software Quality Index ($\bar{X}_{overall}$):
$$\bar{X}_{overall} = \frac{\sum_{c=1}^{C} \bar{X}_c}{C}$$

Where:
- $C$ = Total number of evaluated ISO/IEC 25010 characteristics

---

## 6. PART A: Officers and Administrative Staff Survey (N = 5)

*(Target Respondents: Department Director, Property Custodians, Student Organization Officers, Faculty Adviser)*  
Evaluates all **six (6) ISO/IEC 25010 quality characteristics** critical to system administration, operations, security, and sustainability. (Total: 30 Questions)

### A.1. Functional Suitability
*Measures the degree to which StockPilot provides functions that meet stated and implied needs when used under specified conditions.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **FS-01** | **Item Registry & Categorization:** StockPilot allows custodians to accurately register assets with detailed specifications, unique serial numbers, acquisition costs, locations, and category taxonomies. | | | | | |
| **FS-02** | **QR Code Generation:** The system accurately generates unique, printable QR codes for newly registered assets and seamlessly maps scanned tokens to the corresponding asset profile. | | | | | |
| **FS-03** | **Borrow & Approval Workflow:** The system completely supports the lifecycle of item borrow requests, including pending queue management, officer approval/rejection with remarks, and check-in/check-out execution. | | | | | |
| **FS-04** | **Inspection & Condition Management:** StockPilot provides explicit workflows to document physical condition inspections (Good, Damaged, Under Maintenance, Lost) and log degradation notes. | | | | | |
| **FS-05** | **Reports & Data Export:** The reporting module successfully compiles filtered inventory summaries, custody history, and depreciation logs into exportable PDF, Excel, or CSV formats. | | | | | |

---

### A.2. Performance Efficiency
*Measures the performance of StockPilot relative to the amount of resources used under stated conditions.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **PE-01** | **QR Scanning & Resolution Latency:** Camera-based QR code scanning decodes asset tokens and retrieves full item specifications within two (2) seconds without noticeable lag. | | | | | |
| **PE-02** | **Database Query & Filtering Speed:** The inventory registry table filters hundreds of asset records by category, status, and custodian without UI freezing or server timeouts. | | | | | |
| **PE-03** | **Report Compilation Throughput:** Generating and downloading comprehensive PDF/Excel reports of heavy asset ledgers is accomplished quickly within acceptable wait thresholds. | | | | | |
| **PE-04** | **System Resource Footprint:** The web application maintains low client-side CPU and memory consumption during continuous usage on standard department workstation browsers. | | | | | |
| **PE-05** | **Concurrent Operation Handling:** StockPilot sustains multi-user activity (e.g., officers approving requests while members submit borrow slips) without throughput degradation. | | | | | |

---

### A.3. Usability
*Measures the degree to which StockPilot can be understood, learned, operated, and attractive to administrative users.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **US-01** | **Dashboard Layout & Clarity:** The administrative dashboard visually communicates key asset statistics (total assets, active borrows, overdue items, damaged equipment) in an intuitive layout. | | | | | |
| **US-02** | **Operational Learnability:** New administrative officers can understand asset registration, borrow approval, and reporting features quickly without extensive technical training. | | | | | |
| **US-03** | **Error Prevention & Validation:** Form inputs (e.g., asset serial numbers, dates of return, numeric costs) feature clear input constraints and real-time validation to prevent human data-entry errors. | | | | | |
| **US-04** | **Navigation & Workflow Directness:** Moving between the registry, borrow requests, QR scanner, and audit logs requires minimal clicks and maintains clear breadcrumb cues. | | | | | |
| **US-05** | **User Interface Aesthetics:** The UI design exhibits professional typography, consistent color schemes, responsive tables, and clean visual hierarchy suited for academic administration. | | | | | |

---

### A.4. Reliability
*Measures the degree to which StockPilot performs specified functions under stated conditions for a specified period of time.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **RE-01** | **System Availability & Uptime:** StockPilot remains reliably available and operational without random server crashes or service termination during operational hours. | | | | | |
| **RE-02** | **Fault Tolerance:** If invalid inputs, network hiccups, or camera access denials occur during QR scanning, the system alerts the user gracefully without crashing the web page. | | | | | |
| **RE-03** | **Transaction Consistency:** Custody transitions (e.g., changing asset status from "Borrowed" to "Available") maintain database atomicity, preventing duplicate records or orphaned states. | | | | | |
| **RE-04** | **Session Recovery & Data Persistence:** In-progress form entries or pending reviews are preserved or handled smoothly if the user refreshes or experiences temporary disconnections. | | | | | |
| **RE-05** | **Error Logging & Notification:** Critical system exceptions and failed actions trigger intelligible diagnostic alerts rather than unhandled raw code stack traces. | | | | | |

---

### A.5. Security
*Measures the degree to which StockPilot protects information and data so that persons or systems have the degree of data access appropriate to their types and levels of authorization.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **SE-01** | **Role-Based Access Control (RBAC):** Privileges are strictly segregated so that regular members cannot approve borrow slips, alter asset profiles, or inspect administrative logs. | | | | | |
| **SE-02** | **Authentication & Password Protection:** User login procedures enforce strong password standards, hashed credential storage, and secure authentication tokens. | | | | | |
| **SE-03** | **Session Security & Timeout:** User sessions automatically expire or protect against unauthorized session hijacking, cross-site request forgery, or unauthenticated URL tampering. | | | | | |
| **SE-04** | **Immutable Audit Trail:** All critical operations (asset creation, status modification, borrow approvals, condition overrides) are permanently recorded in an unalterable audit log with timestamps and user IDs. | | | | | |
| **SE-05** | **Data Integrity & Non-Repudiation:** Custody transaction logs definitively identify the approving officer and receiving borrower, preventing repudiation of equipment handovers. | | | | | |

---

### A.6. Maintainability
*Measures the degree of effectiveness and efficiency with which StockPilot can be modified, adapted, or enhanced by developers.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **MA-01** | **Architectural Modularity:** The application adheres to a modular architecture separating presentation, business logic, QR decoding, and persistence layers. | | | | | |
| **MA-02** | **Schema Extensibility:** The relational database design accommodates future extensions, such as adding custom asset attributes, departments, or warranty tracking tables. | | | | | |
| **MA-03** | **Analyzability & Diagnostics:** System logs and debugging instrumentation make it straightforward for developers to locate root causes of software anomalies or failed requests. | | | | | |
| **MA-04** | **Ease of Modification:** Adding new operational asset categories, inspection criteria, or export templates can be achieved without disrupting existing functional modules. | | | | | |
| **MA-05** | **Data Backup & Restorability:** The database structure and configuration files facilitate standard database backup, export dumps, and restoration procedures. | | | | | |

---

## 7. PART B: General Members Survey (N = 20)

*(Target Respondents: Student Organization Members, Student Borrowers, Department End-Users)*  
Focuses on the end-user journey: **Functional Suitability** of the borrowing cycle, **Usability** of discovery and mobile UI, and **Performance Efficiency** of scans and submissions. (Total: 20 Questions)

### B.1. Functional Suitability (Borrowing & Asset Tracking Workflow)
*Measures whether member-facing features satisfy everyday asset searching, requesting, and returning requirements.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **M-FS-01** | **Asset Catalog Browsing:** StockPilot provides an organized view of all items available for borrowing, complete with item names, categories, descriptions, and current availability status. | | | | | |
| **M-FS-02** | **Search & Keyword Filtering:** Members can quickly search for specific equipment (e.g., "Projector", "HDMI Adapter", "Arduino Kit") by keyword or category filter. | | | | | |
| **M-FS-03** | **Borrow Request Submission:** The borrow request modal is straightforward, allowing users to specify the purpose of borrowing, desired borrowing duration, and return dates. | | | | | |
| **M-FS-04** | **Real-Time Status Tracking:** Members can easily monitor the status of their submitted requests (e.g., Pending, Approved, Rejected, Released, Returned) from their member portal. | | | | | |
| **M-FS-05** | **Officer Remarks Visibility:** If a borrow request is rejected or modified, the officer's explanation or instructions are clearly visible to the member. | | | | | |
| **M-FS-06** | **Return Due Date Reminders:** The system clearly highlights approaching or overdue return deadlines for items currently under the member's custody. | | | | | |
| **M-FS-07** | **Borrow History Record:** Members can review a clear personal history log of all items they have previously borrowed and returned. | | | | | |

---

### B.2. Usability (User Experience & Mobile Accessibility)
*Measures ease of use, interface intuitiveness, and accessibility across devices.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **M-US-01** | **Simplicity of Navigation:** The user interface is straightforward, enabling first-time student users to find items and submit requests without confusion. | | | | | |
| **M-US-02** | **Mobile Responsiveness:** The web portal adapts seamlessly when opened on mobile phones, with legible text, properly scaled buttons, and clean layouts. | | | | | |
| **M-US-03** | **QR Asset Scanning Ease:** Scanning an equipment's physical QR label with a mobile phone camera instantly opens the exact item details card. | | | | | |
| **M-US-04** | **Visual Status Indicators:** Status badges (e.g., green for "Available", yellow for "Borrowed", red for "Under Maintenance") clearly convey item state at a glance. | | | | | |
| **M-US-05** | **Form Feedback & Guidance:** When submitting a borrow request, helpful inline validation messages prompt the user if required fields are omitted. | | | | | |
| **M-US-06** | **Clarity of Instructions:** On-screen prompts, help tooltips, and action buttons (e.g., "Request Borrow", "Cancel Request") use clear, unambiguous phrasing. | | | | | |
| **M-US-07** | **Aesthetic Visual Appeal:** The overall graphical look and feel of the application is modern, pleasant to read, and free of clutter. | | | | | |
| **M-US-08** | **Minimal Steps to Complete Request:** Filing an asset borrow request requires only a few clicks and minimal data entry, saving time compared to manual paperwork. | | | | | |

---

### B.3. Performance Efficiency (Speed & Responsiveness)
*Measures system speed and responsiveness from the end-user perspective.*

| Item # | Indicator / Evaluation Statement | SD (1) | D (2) | N (3) | A (4) | SA (5) |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: |
| **M-PE-01** | **Catalog Loading Speed:** The catalog page loads promptly without prolonged spinners or delays when browsing inventory. | | | | | |
| **M-PE-02** | **Instant Search Filtering:** Typing into the asset search bar filters item results instantly without stutter or page reloads. | | | | | |
| **M-PE-03** | **Submission Confirmation Time:** Submitting a borrow request completes and displays an instant success confirmation dialogue within one to two seconds. | | | | | |
| **M-PE-04** | **Mobile Camera Scanner Response:** The in-app QR scanner recognizes the QR code rapidly upon camera alignment. | | | | | |
| **M-PE-05** | **Smooth Interaction Flow:** The portal transitions between pages and tabs smoothly without freezing the user's mobile or desktop browser. | | | | | |

---

## 8. Qualitative Feedback and Recommendations

Please share any additional qualitative insights, difficulties encountered, or suggestions for future enhancements:

1. **What specific feature of StockPilot did you find most helpful or well-designed?**  
   ___________________________________________________________________________________________________  
   ___________________________________________________________________________________________________

2. **Did you encounter any bugs, confusing steps, or performance delays during your testing?**  
   ___________________________________________________________________________________________________  
   ___________________________________________________________________________________________________

3. **What additional capabilities or improvements would you recommend for future iterations of StockPilot?**  
   ___________________________________________________________________________________________________  
   ___________________________________________________________________________________________________

---

## 9. Evaluation Sign-off & Certification

I hereby attest that I have evaluated the **StockPilot** system objectively and that the ratings provided herein represent my genuine operational experience with the software application.

______________________________________________  
**Signature of Evaluator / Respondent**  
**Date Signed:** ______________________________

---
*End of ISO/IEC 25010 Evaluation Instrument*

# Library-management-system

📖 LMS: Theoretical Framework & System Overview
1. Project Abstract
LMS is a web-based automation system designed to digitize the manual operations of a library. The primary objective is to replace traditional paper-based record-keeping (ledgers) with a relational database system. It facilitates the efficient management of book inventory, student records, and the circulation process (issuing and returning books), ensuring data accuracy and real-time availability tracking.

2. System Architecture
The system follows a standard Client-Server Architecture:

Client Side (Frontend): Provides the user interface (UI) using HTML, CSS (Tailwind), and JavaScript. It handles user inputs (search queries, form submissions) and displays data (book availability, dashboards).

Server Side (Backend): Built on PHP, it processes logic (validations, calculations) and manages sessions.

Database: MySQL acts as the centralized repository, maintaining relationships between books, students, and transaction logs.

3. Functional Modules
The system is divided into two distinct functional modules based on Role-Based Access Control (RBAC):

A. Administrator Module (The Controller)
The Admin has full CRUD (Create, Read, Update, Delete) privileges.

Inventory Control: Manages the physical stock of books. The system distinguishes between "Total Quantity" (permanent stock) and "Available Quantity" (currently on shelf).

Circulation Management: Handles the lifecycle of a book loan.

Issuing: Linking a specific book to a student.

Returning: Unlinking the book and restoring stock.

User Management: The ability to register new students and remove records, with integrity checks to prevent deleting students who still hold library assets.

B. Student Module (The Viewer)
The Student has Read-Only privileges with limited Write access (Registration only).

Real-Time Search: Allows users to query the database to check if a book is physically available on the shelf before visiting the library.

Personal Dashboard: A dedicated portal to view borrowing history, check current liabilities (active books), and monitor due dates.

4. Key Operational Logic (Algorithms)
🔄 The "Smart Stock" Logic
Unlike simple list-keeping, LibStream dynamically calculates availability.

Formula: Available Copies = Total Copies - Currently Issued Copies.

Mechanism: When a book is issued, the available count decrements by 1. When returned, it increments by 1. This ensures the digital record always matches the physical shelf.

🛡️ Duplicate Issue Prevention
To prevent errors and hoarding, the system implements a logical gate during the issuing process.

Logic: Before issuing, the system queries the transaction table.

Condition: IF (Student has Book_X) AND (Status is 'Issued') THEN Block Transaction.

Result: A student cannot borrow a second copy of a book they already hold.

📅 Due Date Calculation
The system automates time management to enforce library rules.

Logic: Due Date = Issue Date + 15 Days.

Visual Cues: The system programmatically compares the current date with the due date (or return status) to display status indicators (e.g., Red for "Issued/Due", Green for "Returned").

5. Data Integrity & Security
Session Management: The system uses PHP Sessions to protect the Admin and Student dashboards. Unauthenticated users attempting to access internal URLs are automatically redirected to the login page.

Referential Integrity: The database uses Foreign Keys to link Borrowed Books to Students. This prevents "Orphaned Records" (e.g., you cannot delete a book from the database if it is currently issued to a student).
# LabFix Project Diagrams

These diagrams describe the PHP application in this repository and its MySQL database, `lab_issue_db`.

> **Schema note:** No database migration or schema definition is included in the repository. The entity fields and the optional `users`–`issues` relationship below are inferred from the SQL statements in the PHP files. Confirm field types, nullability, indexes, and foreign-key constraints against the deployed database before using this as a physical schema.
>
> **Class diagram note:** The PHP application is procedural. The class diagram is a conceptual view of its domain entities and page/helper responsibilities, not a claim that these PHP classes exist in source code.

## 1. Entity-Relationship Diagram

```mermaid
erDiagram
    USERS {
        int id PK
        string name
        string email
        string password
        string role
    }

    ISSUES {
        int id PK
        int user_id FK
        string student_name
        string computer_no
        string lab_no
        string issue_category
        text description
        date date_reported
        string status
    }

    USERS o|--o{ ISSUES : "may be associated with"
```

`user_id` is populated for student-submitted issues. The Admin issue form does not provide `user_id`, so an Admin-created issue may be unlinked. This relationship is logical based on application queries; a database foreign-key constraint is not confirmed.

## 2. Data Flow Diagrams

### Level 0 — Context Diagram

```mermaid
flowchart LR
    Student[Student]
    Admin[Admin]
    System((0. LabFix Issue Management System))

    Student -->|Registration, credentials, issue reports, list requests| System
    System -->|Account result, dashboard, own issue list and statuses| Student
    Admin -->|Credentials, issue reports, search, update and delete requests| System
    System -->|Dashboard statistics, issue records, user list and action results| Admin
```

### Level 1 — Major Processes and Data Stores

```mermaid
flowchart LR
    Student[Student]
    Admin[Admin]

    Auth([1.0 Register, authenticate and manage sessions])
    StudentPortal([2.0 Student portal])
    Report([3.0 Submit issue])
    AdminPanel([4.0 Admin dashboard and user view])
    Manage([5.0 Search and manage issues])
    Users[(D1 Users)]
    Issues[(D2 Issues)]

    Student -->|Register or sign-in credentials| Auth
    Admin -->|Sign-in credentials| Auth
    Auth -->|Check account and role| Users
    Auth -->|Create Student account| Users
    Users -->|Account data| Auth
    Auth -->|Student session| StudentPortal
    Auth -->|Admin session| AdminPanel

    Student -->|Dashboard and own-issues requests| StudentPortal
    StudentPortal -->|Read own issues by user_id| Issues
    Issues -->|Own issue records and counts| StudentPortal
    StudentPortal -->|Dashboard, issue list and statuses| Student

    Student -->|Issue details and CSRF token| Report
    Report -->|Insert student issue with user_id| Issues
    Issues -->|Insert result| Report
    Report -->|Confirmation or validation error| Student

    Admin -->|Dashboard, user-list and password-change requests| AdminPanel
    AdminPanel -->|Read users| Users
    AdminPanel -->|Update Admin password| Users
    Users -->|User records| AdminPanel
    AdminPanel -->|Read issue totals and recent records| Issues
    Issues -->|Statistics and recent issues| AdminPanel
    AdminPanel -->|Dashboard and user list| Admin

    Admin -->|New issue details| Report
    Report -->|Insert Admin issue without user_id| Issues
    Admin -->|Search, status filter, edit or delete request| Manage
    Manage -->|Read, update or delete issue records| Issues
    Issues -->|Matching records and operation result| Manage
    Manage -->|Issue list and action result| Admin
```

### Level 2 — Issue Intake and Administration

```mermaid
flowchart TD
    Student[Student]
    Admin[Admin]
    Session[(Authenticated session)]
    Issues[(D2 Issues)]

    Capture([2.1 Capture report or management request])
    Access([2.2 Check role and CSRF token])
    Validate([2.3 Validate fields and allowed values])
    Owner([2.4 Set reporter data])
    Create([2.5 Create issue as Pending])
    Search([2.6 Search or filter issues])
    Edit([2.7 Update issue fields or status])
    Delete([2.8 Delete issue])
    Result([2.9 Return page, confirmation or error])
    Valid{Input valid?}
    Action{Admin action?}

    Student -->|Report form| Capture
    Admin -->|Report, search, edit or delete form| Capture
    Capture --> Access
    Access -->|Check role and CSRF token| Session
    Session -->|Authorized session data| Access
    Access --> Validate
    Validate --> Valid

    Valid -->|No| Result
    Result -->|Validation or access error| Student
    Result -->|Validation or access error| Admin
    Valid -->|Yes, new report| Owner

    Owner -->|Student: session user_id and name; current date| Create
    Owner -->|Admin: supplied student name and date; no user_id| Create
    Create -->|Insert issue with Pending status| Issues
    Issues -->|Insert result| Result

    Valid -->|Yes, Admin management request| Action
    Action -->|Search or status filter| Search
    Search -->|Read matching issues| Issues
    Issues -->|Matching issue records| Result
    Action -->|Edit| Edit
    Edit -->|Update issue details and status| Issues
    Issues -->|Update result| Result
    Action -->|Delete| Delete
    Delete -->|Delete issue by id| Issues
    Issues -->|Delete result| Result

    Result -->|Issue list or action result| Admin
    Result -->|Issue list or confirmation| Student
```

## 3. Conceptual Class Diagram

```mermaid
classDiagram
    direction LR

    class User {
        +int id
        +string name
        +string email
        +string password
        +string role
    }

    class Issue {
        +int id
        +int user_id
        +string student_name
        +string computer_no
        +string lab_no
        +string issue_category
        +string description
        +date date_reported
        +string status
    }

    class AuthHelper {
        +start_app_session()
        +is_authenticated()
        +require_role(requiredRole)
        +set_authenticated_user(user)
        +verify_csrf_token(token)
    }

    class StudentPages {
        +register()
        +show_dashboard()
        +report_issue()
        +list_own_issues()
    }

    class AdminPages {
        +show_dashboard()
        +list_users()
        +report_issue()
        +search_issues()
        +edit_issue()
        +delete_issue()
        +change_password()
    }

    class Database {
        +connect()
        +query_users()
        +query_issues()
    }

    User "0..1" --> "0..*" Issue : associated with
    StudentPages ..> AuthHelper : checks student access
    AdminPages ..> AuthHelper : checks admin access
    StudentPages ..> Database : reads and creates records
    AdminPages ..> Database : reads and manages records
    AuthHelper ..> User : authenticates account
```

## 4. Activity Flow Diagram

```mermaid
flowchart TD
    Start([Start])
    LoginPage[Open login page]
    Choice{Has an account?}
    Register[Register as Student]
    SaveAccount[Validate details and create Student account]
    Credentials[Submit email and password]
    Authenticate{Credentials valid and role allowed?}
    Role{Account role?}
    StudentHome[Open Student dashboard]
    StudentChoice{Student action?}
    ReportStudent[Submit issue report]
    ShowOwn[View dashboard or own issues]
    AdminHome[Open Admin dashboard]
    AdminChoice{Admin action?}
    ReportAdmin[Create issue for a student]
    Browse[Search or filter issues]
    Manage{Choose issue action}
    Update[Edit issue details or status]
    Remove[Delete issue]
    Logout[Log out]
    End([End])

    Start --> LoginPage
    LoginPage --> Choice
    Choice -->|No| Register
    Register --> SaveAccount
    SaveAccount -->|Success| StudentHome
    SaveAccount -->|Invalid or duplicate details| Register
    Choice -->|Yes| Credentials
    Credentials --> Authenticate
    Authenticate -->|No| LoginPage
    Authenticate -->|Yes| Role
    Role -->|Student| StudentHome
    Role -->|Admin| AdminHome

    StudentHome --> StudentChoice
    StudentChoice -->|Report issue| ReportStudent
    ReportStudent -->|Valid report saved as Pending| StudentHome
    ReportStudent -->|Invalid input or token| ReportStudent
    StudentChoice -->|View issues| ShowOwn
    ShowOwn --> StudentChoice
    StudentChoice -->|Log out| Logout

    AdminHome --> AdminChoice
    AdminChoice -->|Create issue| ReportAdmin
    ReportAdmin -->|Valid report saved as Pending| AdminHome
    ReportAdmin -->|Invalid input or token| ReportAdmin
    AdminChoice -->|Manage issues| Browse
    Browse --> Manage
    Manage -->|Edit| Update
    Update -->|Saved| Browse
    Manage -->|Delete| Remove
    Remove -->|Deleted| Browse
    Manage -->|Return to list| Browse
    AdminChoice -->|Dashboard or user list| AdminHome
    AdminChoice -->|Log out| Logout

    Logout --> End
```

## 5. Sequence Diagram — Student Issue Submission

```mermaid
sequenceDiagram
    actor Student
    participant Browser
    participant Report as student/report_issue.php
    participant Auth as config/auth.php
    participant DB as MySQL lab_issue_db
    participant List as student/my_issues.php

    Student->>Browser: Open report page
    Browser->>Report: GET report_issue.php
    Report->>Auth: require_role(Student)
    Auth-->>Report: Validate active Student session
    Report-->>Browser: Render form with CSRF token

    Student->>Browser: Enter computer, lab, category and description
    Browser->>Report: POST form and CSRF token
    Report->>Auth: verify_csrf_token(token)
    Auth-->>Report: Token valid or invalid

    alt Token invalid or fields invalid
        Report-->>Browser: Render form with validation error
    else Token and fields valid
        Report->>Report: Read user_id and name from session
        Report->>DB: INSERT issue with date CURDATE and status Pending
        DB-->>Report: Insert result
        Report-->>Browser: Redirect to my_issues.php?reported=1
        Browser->>List: GET my_issues.php
        List->>Auth: require_role(Student)
        Auth-->>List: Validate active Student session
        List->>DB: SELECT issues WHERE user_id = session user_id
        DB-->>List: Student's issue records
        List-->>Browser: Render issue list and success message
        Browser-->>Student: Show submitted issue and current status
    end
```

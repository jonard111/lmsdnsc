# Library Management System - Database Schema Documentation

## Overview
This document describes the complete database schema for the Library Management System (LMS). The system supports multiple user roles (Admin, Student, Faculty, Head Librarian, Assistant) and manages books, ebooks, borrows, reservations, fines, and notifications.

## Database Tables

### 1. Users Table
**Purpose**: Stores user account information for all system users.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| name | string(255) | NOT NULL | Full name of user |
| firstName | string(255) | NULLABLE | First name |
| lastName | string(255) | NULLABLE | Last name |
| email | string(255) | UNIQUE, NOT NULL | User email address |
| password | string(255) | NOT NULL | Hashed password |
| role | string(255) | DEFAULT 'student' | User role: admin, student, faculty, head, assistant |
| email_verified_at | timestamp | NULLABLE | Email verification timestamp |
| remember_token | string(100) | NULLABLE | Remember me token |
| created_at | timestamp | NULLABLE | Account creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Has many Borrows
- Has many Reservations
- Has many Announcements
- Has many Notifications
- Has one UserProfile

---

### 2. Books Table
**Purpose**: Stores physical book information in the library.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique book identifier |
| title | string(255) | NOT NULL | Book title |
| author | string(255) | NOT NULL | Book author |
| isbn | string(255) | NULLABLE | International Standard Book Number |
| description | text | NULLABLE | Book description |
| cover_image | string(255) | NULLABLE | Path to cover image |
| quantity | integer | DEFAULT 1 | Total copies available |
| available | integer | DEFAULT 1 | Currently available copies |
| category | string(255) | NULLABLE | Book category |
| publication_year | year | NULLABLE | Year of publication |
| publisher | string(255) | NULLABLE | Publisher name |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Has many Borrows
- Has many Reservations
- Belongs to Category (via category field)

---

### 3. Ebooks Table
**Purpose**: Stores digital book (ebook) information.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique ebook identifier |
| title | string(255) | NOT NULL | Ebook title |
| author | string(255) | NOT NULL | Ebook author |
| isbn | string(255) | NULLABLE | International Standard Book Number |
| description | text | NULLABLE | Ebook description |
| cover_image | string(255) | NULLABLE | Path to cover image |
| file_path | string(255) | NULLABLE | Path to ebook file |
| category | string(255) | NULLABLE | Ebook category |
| publication_year | year | NULLABLE | Year of publication |
| publisher | string(255) | NULLABLE | Publisher name |
| downloads | integer | DEFAULT 0 | Download count |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to Category (via category field)

---

### 4. Borrows Table
**Purpose**: Tracks book borrowing transactions.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique borrow identifier |
| user_id | bigint | FOREIGN KEY → users.id | User who borrowed the book |
| book_id | bigint | FOREIGN KEY → books.id | Book being borrowed |
| borrow_date | date | NOT NULL | Date book was borrowed |
| due_date | date | NOT NULL | Expected return date |
| return_date | date | NULLABLE | Actual return date |
| status | enum | DEFAULT 'pending' | Status: pending, borrowed, returned, overdue |
| notes | text | NULLABLE | Additional notes |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to User
- Belongs to Book
- Has one Fine (if overdue)

**Indexes**:
- user_id
- book_id
- status
- due_date

---

### 5. Reservations Table
**Purpose**: Tracks book reservation requests.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique reservation identifier |
| user_id | bigint | FOREIGN KEY → users.id | User making reservation |
| book_id | bigint | FOREIGN KEY → books.id | Book being reserved |
| reservation_date | date | NOT NULL | Date reservation was made |
| expiry_date | date | NOT NULL | Reservation expiry date |
| status | enum | DEFAULT 'pending' | Status: pending, approved, cancelled, expired |
| notes | text | NULLABLE | Additional notes |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to User
- Belongs to Book

**Indexes**:
- user_id
- book_id
- status
- expiry_date

---

### 6. Announcements Table
**Purpose**: Stores system announcements and notices.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique announcement identifier |
| title | string(255) | NOT NULL | Announcement title |
| content | text | NOT NULL | Announcement content |
| type | string(255) | DEFAULT 'general' | Type: general, upcoming, notice, new |
| user_id | bigint | FOREIGN KEY → users.id | User who created announcement |
| is_active | boolean | DEFAULT true | Whether announcement is active |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to User

**Indexes**:
- user_id
- is_active
- type

---

### 7. Notifications Table
**Purpose**: Stores user-specific notifications.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique notification identifier |
| user_id | bigint | FOREIGN KEY → users.id | User receiving notification |
| title | string(255) | NOT NULL | Notification title |
| message | text | NOT NULL | Notification message |
| type | string(255) | DEFAULT 'info' | Type: info, warning, success, error |
| is_read | boolean | DEFAULT false | Whether notification has been read |
| link | string(255) | NULLABLE | Optional link to related page |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to User

**Indexes**:
- user_id
- is_read
- type

---

### 8. Fines Table
**Purpose**: Tracks fines for overdue books or other violations.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique fine identifier |
| user_id | bigint | FOREIGN KEY → users.id | User who owes the fine |
| borrow_id | bigint | FOREIGN KEY → borrows.id | Related borrow transaction |
| amount | decimal(10,2) | NOT NULL | Fine amount |
| reason | string(255) | NULLABLE | Reason for fine (e.g., overdue, damaged) |
| status | enum | DEFAULT 'pending' | Status: pending, paid, waived |
| due_date | date | NULLABLE | Fine payment due date |
| paid_date | date | NULLABLE | Date fine was paid |
| notes | text | NULLABLE | Additional notes |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to User
- Belongs to Borrow

**Indexes**:
- user_id
- borrow_id
- status

---

### 9. Categories Table
**Purpose**: Manages book and ebook categories.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique category identifier |
| name | string(255) | NOT NULL, UNIQUE | Category name |
| description | text | NULLABLE | Category description |
| slug | string(255) | NULLABLE, UNIQUE | URL-friendly category name |
| is_active | boolean | DEFAULT true | Whether category is active |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Has many Books (via category field)
- Has many Ebooks (via category field)

**Indexes**:
- name
- slug
- is_active

---

### 10. User Profiles Table
**Purpose**: Stores additional user profile information.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique profile identifier |
| user_id | bigint | FOREIGN KEY → users.id, UNIQUE | Associated user |
| phone | string(255) | NULLABLE | Phone number |
| address | text | NULLABLE | Physical address |
| student_id | string(255) | NULLABLE | Student ID (for students) |
| employee_id | string(255) | NULLABLE | Employee ID (for faculty/staff) |
| department | string(255) | NULLABLE | Department name |
| profile_image | string(255) | NULLABLE | Path to profile image |
| bio | text | NULLABLE | User biography |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to User (one-to-one)

**Indexes**:
- user_id (unique)
- student_id
- employee_id

---

### 11. Activity Logs Table
**Purpose**: Tracks system activities and user actions for auditing.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | bigint | PRIMARY KEY, AUTO_INCREMENT | Unique log identifier |
| user_id | bigint | FOREIGN KEY → users.id, NULLABLE | User who performed action |
| action | string(255) | NOT NULL | Action performed (e.g., 'book.borrowed', 'book.returned') |
| model_type | string(255) | NULLABLE | Model type (e.g., 'App\Models\Book') |
| model_id | bigint | NULLABLE | Model ID |
| description | text | NULLABLE | Detailed description |
| ip_address | string(45) | NULLABLE | IP address of user |
| user_agent | text | NULLABLE | User agent string |
| created_at | timestamp | NULLABLE | Record creation timestamp |
| updated_at | timestamp | NULLABLE | Last update timestamp |

**Relationships**:
- Belongs to User (nullable)

**Indexes**:
- user_id
- action
- model_type
- model_id
- created_at

---

## Entity Relationship Diagram (ERD) Summary

```
Users
├── Borrows (1:N)
├── Reservations (1:N)
├── Announcements (1:N)
├── Notifications (1:N)
├── Fines (1:N)
└── UserProfile (1:1)

Books
├── Borrows (1:N)
└── Reservations (1:N)

Ebooks
└── (No direct relationships, standalone)

Categories
└── Books/Ebooks (via category field)

Borrows
├── User (N:1)
├── Book (N:1)
└── Fine (1:1, optional)

Reservations
├── User (N:1)
└── Book (N:1)

Fines
├── User (N:1)
└── Borrow (N:1)

Activity Logs
└── User (N:1, optional)
```

## Indexes Summary

### Performance Indexes
- **users**: email (unique), role
- **books**: category, isbn, title
- **borrows**: user_id, book_id, status, due_date
- **reservations**: user_id, book_id, status, expiry_date
- **notifications**: user_id, is_read
- **fines**: user_id, borrow_id, status
- **activity_logs**: user_id, action, created_at

## Business Rules

1. **Borrowing Rules**:
   - A user can borrow multiple books
   - A book can be borrowed by multiple users (different copies)
   - Borrow status transitions: pending → borrowed → returned
   - Overdue status is calculated based on due_date

2. **Reservation Rules**:
   - A user can reserve multiple books
   - A book can have multiple reservations
   - Reservations expire after expiry_date
   - Status transitions: pending → approved → (borrowed or cancelled)

3. **Fine Rules**:
   - Fines are created for overdue books
   - Fine amount is calculated based on days overdue
   - Fine status: pending → paid or waived

4. **User Roles**:
   - **admin**: Full system access
   - **student**: Can borrow books, view ebooks, make reservations
   - **faculty**: Same as student with extended privileges
   - **head**: Can manage borrows/returns, view reports, manage reservations
   - **assistant**: Can manage books, process borrows/returns, manage students

5. **Notifications**:
   - Created automatically for borrows, returns, reservations, fines
   - Users can mark notifications as read
   - Notifications can have links to related pages

## Migration Order

1. users
2. categories
3. books
4. ebooks
5. user_profiles
6. borrows
7. reservations
8. announcements
9. notifications
10. fines
11. activity_logs
12. indexes (add_indexes_to_existing_tables)


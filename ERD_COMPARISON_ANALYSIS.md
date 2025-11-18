# ERD Comparison Analysis

## Database Schema from ERD Image

Based on the ERD diagram provided, here are the 7 main tables:

### 1. ANNOUNCEMENT Table
- **PK**: `AnnouncementID`
- **FK**: `UserID` (Posted by)
- **Fields**: `Title`, `Message`, `Audience (Student, Faculty, etc.)`, `Created_at`, `Schedule`, `Status (active, expired)`

### 2. USER Table
- **PK**: `UserID`
- **Fields**: `First_name`, `Last_name`, `Email`, `Password`, `Role (Admin, Librarian, etc.)`, `Account_status`, `Registration_date`

### 3. BOOK RESERVATION Table
- **PK**: `ReservationID`
- **FK**: `UserID`, `BookID`
- **Fields**: `Reservation_date`, `Status`

### 4. PENALTY Table
- **PK**: `PenaltyID`
- **FK**: `TransactionID`
- **Fields**: `Penalty_amount`, `Penalty_status`, `Payment_date`

### 5. BOOK TRANSACTION Table
- **PK**: `TransactionID`
- **FK**: `UserID`, `BookID`
- **Fields**: `Borrow_date`, `Due_date`, `Return_date`, `Status`, `Penalty_amount`

### 6. BOOK Table
- **PK**: `BookID`
- **FK**: `CategoryID`
- **Fields**: `Title`, `Author`, `Publisher`, `ISBN`, `Availability_status`, `Quantity`, `Borrow_count`

### 7. BOOK CATEGORY Table
- **PK**: `CategoryID`
- **Fields**: `Category_name`, `Description`

## Current Database Structure Comparison

### ✅ Matches Found:

1. **users** table ✅
   - Has: id, firstName, lastName, email, password, role
   - Missing: `Account_status` field (we have email_verified_at instead)
   - Note: We use `name` field as well

2. **announcements** table ✅
   - Has: id, title, content, user_id, is_active, created_at
   - Missing: `Audience` field, `Schedule` field
   - Note: We have `type` field which might serve similar purpose

3. **reservations** table ✅
   - Has: id, user_id, book_id, reservation_date, status
   - Matches ERD structure

4. **borrows** table ✅ (matches BOOK TRANSACTION)
   - Has: id, user_id, book_id, borrow_date, due_date, return_date, status
   - Note: ERD shows `Penalty_amount` in transaction, but we have separate `fines` table

5. **fines** table ✅ (matches PENALTY)
   - Has: id, user_id, borrow_id, amount, reason, status, due_date, paid_date
   - Note: ERD shows FK to `TransactionID`, we use `borrow_id` which is correct

6. **books** table ⚠️
   - Has: id, title, author, isbn, publisher, quantity, available
   - Missing: `CategoryID` FK (we have `category` as string)
   - Missing: `Borrow_count` field
   - Note: We have `description`, `cover_image`, `publication_year` which are good additions

7. **categories** table ✅ (matches BOOK CATEGORY)
   - Has: id, name, description
   - Matches ERD structure

## Required Updates Based on ERD

### 1. Books Table Updates Needed:
- [ ] Add `category_id` foreign key (replace string `category` field)
- [ ] Add `borrow_count` integer field

### 2. Announcements Table Updates Needed:
- [ ] Add `audience` field (enum: student, faculty, all, etc.)
- [ ] Add `schedule` field (datetime for scheduled announcements)

### 3. Users Table Updates Needed:
- [ ] Add `account_status` field (enum: active, inactive, suspended, etc.)

### 4. Borrows Table:
- [ ] Consider if `penalty_amount` should be added (though we have separate fines table)

## Recommendations

1. **Update Books Table**: Add `category_id` FK and `borrow_count` field
2. **Update Announcements Table**: Add `audience` and `schedule` fields
3. **Update Users Table**: Add `account_status` field
4. **Keep Fines Separate**: The current structure with separate `fines` table is better than storing penalty_amount in transactions

## Next Steps

Would you like me to:
1. Create migrations to add missing fields?
2. Update the models to reflect these changes?
3. Update the controllers to use the new fields?



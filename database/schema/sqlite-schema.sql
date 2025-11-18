CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "role" varchar not null default 'student',
  "firstName" varchar,
  "lastName" varchar,
  "account_status" varchar check("account_status" in('active', 'inactive', 'suspended', 'pending')) not null default 'active'
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" text not null,
  "queue" text not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE IF NOT EXISTS "announcements"(
  "id" integer primary key autoincrement not null,
  "title" varchar not null,
  "content" text not null,
  "type" varchar not null default 'general',
  "user_id" integer not null,
  "is_active" tinyint(1) not null default '1',
  "created_at" datetime,
  "updated_at" datetime,
  "audience" varchar check("audience" in('all', 'student', 'faculty', 'admin', 'head', 'assistant')) not null default 'all',
  "schedule" datetime,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "ebooks"(
  "id" integer primary key autoincrement not null,
  "title" varchar not null,
  "author" varchar not null,
  "isbn" varchar,
  "description" text,
  "cover_image" varchar,
  "file_path" varchar,
  "category" varchar,
  "publication_year" integer,
  "publisher" varchar,
  "downloads" integer not null default '0',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "borrows"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "book_id" integer not null,
  "borrow_date" date not null,
  "due_date" date not null,
  "return_date" date,
  "status" varchar check("status" in('pending', 'borrowed', 'returned', 'overdue')) not null default 'pending',
  "notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("book_id") references "books"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "notifications"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "title" varchar not null,
  "message" text not null,
  "type" varchar not null default 'info',
  "is_read" tinyint(1) not null default '0',
  "link" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "reservations"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "book_id" integer not null,
  "reservation_date" date not null,
  "expiry_date" date not null,
  "status" varchar check("status" in('pending', 'approved', 'cancelled', 'expired')) not null default 'pending',
  "notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("book_id") references "books"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "fines"(
  "id" integer primary key autoincrement not null,
  "borrow_id" integer not null,
  "user_id" integer not null,
  "amount" numeric not null default '0',
  "reason" varchar not null default 'overdue',
  "status" varchar check("status" in('pending', 'paid', 'waived')) not null default 'pending',
  "paid_at" datetime,
  "notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  "due_date" date,
  foreign key("borrow_id") references "borrows"("id") on delete cascade,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE INDEX "fines_user_id_index" on "fines"("user_id");
CREATE INDEX "fines_borrow_id_index" on "fines"("borrow_id");
CREATE INDEX "fines_status_index" on "fines"("status");
CREATE TABLE IF NOT EXISTS "categories"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "description" text,
  "created_at" datetime,
  "updated_at" datetime,
  "slug" varchar,
  "is_active" tinyint(1) not null default '1'
);
CREATE UNIQUE INDEX "categories_name_unique" on "categories"("name");
CREATE TABLE IF NOT EXISTS "user_profiles"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "studentId" varchar,
  "phone" varchar,
  "address" text,
  "department" varchar,
  "yearLevel" varchar,
  "profileImage" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "employee_id" varchar,
  "bio" text,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE INDEX "user_profiles_studentid_index" on "user_profiles"("studentId");
CREATE UNIQUE INDEX "user_profiles_user_id_unique" on "user_profiles"(
  "user_id"
);
CREATE TABLE IF NOT EXISTS "activity_logs"(
  "id" integer primary key autoincrement not null,
  "user_id" integer,
  "action" varchar not null,
  "modelType" varchar,
  "modelId" integer,
  "description" text,
  "ipAddress" varchar,
  "userAgent" text,
  "created_at" datetime not null,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete set null
);
CREATE INDEX "activity_logs_user_id_index" on "activity_logs"("user_id");
CREATE INDEX "activity_logs_action_index" on "activity_logs"("action");
CREATE INDEX "activity_logs_modeltype_modelid_index" on "activity_logs"(
  "modelType",
  "modelId"
);
CREATE INDEX "activity_logs_created_at_index" on "activity_logs"("created_at");
CREATE INDEX "ebooks_isbn_index" on "ebooks"("isbn");
CREATE INDEX "ebooks_category_index" on "ebooks"("category");
CREATE INDEX "ebooks_author_index" on "ebooks"("author");
CREATE INDEX "borrows_user_id_index" on "borrows"("user_id");
CREATE INDEX "borrows_book_id_index" on "borrows"("book_id");
CREATE INDEX "borrows_status_index" on "borrows"("status");
CREATE INDEX "borrows_due_date_index" on "borrows"("due_date");
CREATE INDEX "borrows_borrow_date_index" on "borrows"("borrow_date");
CREATE INDEX "reservations_user_id_index" on "reservations"("user_id");
CREATE INDEX "reservations_book_id_index" on "reservations"("book_id");
CREATE INDEX "reservations_status_index" on "reservations"("status");
CREATE INDEX "reservations_expiry_date_index" on "reservations"("expiry_date");
CREATE INDEX "announcements_user_id_index" on "announcements"("user_id");
CREATE INDEX "announcements_type_index" on "announcements"("type");
CREATE INDEX "announcements_is_active_index" on "announcements"("is_active");
CREATE INDEX "announcements_created_at_index" on "announcements"("created_at");
CREATE INDEX "notifications_user_id_index" on "notifications"("user_id");
CREATE INDEX "notifications_is_read_index" on "notifications"("is_read");
CREATE INDEX "notifications_type_index" on "notifications"("type");
CREATE INDEX "notifications_created_at_index" on "notifications"("created_at");
CREATE UNIQUE INDEX "categories_slug_unique" on "categories"("slug");
CREATE TABLE IF NOT EXISTS "books"(
  "id" integer primary key autoincrement not null,
  "title" varchar not null,
  "author" varchar not null,
  "isbn" varchar,
  "description" text,
  "cover_image" varchar,
  "quantity" integer not null default('1'),
  "available" integer not null default('1'),
  "category" varchar,
  "publication_year" integer,
  "publisher" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "category_id" integer,
  "borrow_count" integer not null default '0',
  foreign key("category_id") references "categories"("id") on delete set null
);
CREATE INDEX "books_author_index" on "books"("author");
CREATE INDEX "books_available_index" on "books"("available");
CREATE INDEX "books_category_index" on "books"("category");
CREATE INDEX "books_isbn_index" on "books"("isbn");

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2025_11_13_061008_add_role_to_users_table',2);
INSERT INTO migrations VALUES(5,'2025_11_13_061013_create_books_table',2);
INSERT INTO migrations VALUES(6,'2025_11_13_061014_create_announcements_table',2);
INSERT INTO migrations VALUES(7,'2025_11_13_061014_create_ebooks_table',2);
INSERT INTO migrations VALUES(8,'2025_11_13_061015_create_borrows_table',2);
INSERT INTO migrations VALUES(9,'2025_11_13_061016_create_notifications_table',2);
INSERT INTO migrations VALUES(10,'2025_11_13_061016_create_reservations_table',2);
INSERT INTO migrations VALUES(11,'2025_11_13_062144_create_fines_table',2);
INSERT INTO migrations VALUES(12,'2025_11_13_062153_create_categories_table',2);
INSERT INTO migrations VALUES(13,'2025_11_13_062200_create_user_profiles_table',2);
INSERT INTO migrations VALUES(14,'2025_11_13_062205_create_activity_logs_table',2);
INSERT INTO migrations VALUES(15,'2025_11_13_062226_add_indexes_to_existing_tables',2);
INSERT INTO migrations VALUES(16,'2025_11_13_065642_update_tables_with_missing_fields',3);
INSERT INTO migrations VALUES(17,'2025_11_18_150000_update_books_table_for_erd',4);
INSERT INTO migrations VALUES(18,'2025_11_18_150001_update_announcements_table_for_erd',4);
INSERT INTO migrations VALUES(19,'2025_11_18_150002_update_users_table_for_erd',4);

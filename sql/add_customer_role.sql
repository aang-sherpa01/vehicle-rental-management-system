-- Run this once if your database was created before the customer role existed.
ALTER TABLE users MODIFY COLUMN role ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer';

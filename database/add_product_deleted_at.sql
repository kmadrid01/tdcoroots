-- Adds soft-delete support to products (Trash / Restore feature)
-- Run this in phpMyAdmin on your live server

ALTER TABLE products ADD COLUMN deleted_at TIMESTAMP NULL DEFAULT NULL AFTER status;

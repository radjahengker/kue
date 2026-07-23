# Database Migrations Guide

## Cara Menjalankan Migrations

### 1. Persiapan Database
1. Buat database MySQL bernama `dapur_mulia`
2. Import file `database.sql` ke phpMyAdmin atau MySQL CLI

### 2. Jalankan Migrations
```bash
php artisan migrate
```

### 3. Jalankan Seeders
```bash
php artisan db:seed --class=DatabaseSeeder
```

## Struktur Migrations

### Tabel Users
- id (PK)
- name, email, password
- phone, address, city, province, postal_code
- avatar
- status (active/inactive)
- timestamps, softDeletes

### Tabel Admins
- id (PK)
- name, email, password
- phone
- role (super_admin/admin)
- status
- timestamps

### Tabel Categories
- id (PK)
- name, slug
- parent_id (FK -> categories.id)
- icon
- image
- sort_order
- status (active/inactive)
- timestamps

### Tabel Products
- id (PK)
- category_id (FK)
- name, slug, description
- price, discount_price
- stock, weight, unit
- image
- is_featured, is_popular, is_new
- status (active/inactive/draft)
- timestamps

### Tabel Product Images
- id (PK)
- product_id (FK)
- image
- sort_order

### Tabel Orders
- id (PK)
- user_id (FK - nullable)
- invoice_number (unique)
- customer_name, customer_phone, customer_email
- shipping_address
- shipping_method, shipping_cost
- payment_method
- total_amount, grand_total
- notes
- status (pending/processing/shipped/completed/cancelled)
- payment_status (unpaid/paid/confirmed/refunded)
- timestamps

### Tabel Order Details
- id (PK)
- order_id (FK)
- product_id (FK)
- product_name, product_price, quantity, subtotal

### Tabel Payments
- id (PK)
- order_id (FK)
- user_id (FK - nullable)
- admin_id (FK - nullable)
- bank_name, account_name, account_number
- amount
- transfer_proof
- status (pending/verified/rejected)
- timestamps

### Tabel Carts
- id (PK)
- user_id (FK - nullable)
- session_id
- product_id (FK)
- quantity
- timestamps

### Tabel Reviews
- id (PK)
- product_id (FK)
- user_id (FK)
- order_id (FK - nullable)
- rating (1-5)
- review
- status (pending/approved/rejected)
- timestamps

### Tabel Wishlists
- id (PK)
- user_id (FK)
- product_id (FK)
- timestamps

### Tabel Banners
- id (PK)
- title, subtitle
- image
- btn_text, btn_link
- sort_order
- status (active/inactive)
- timestamps

### Tabel Contacts
- id (PK)
- name, email, phone
- subject, message
- is_read
- timestamps

### Tabel Testimonials
- id (PK)
- name, position
- content
- avatar
- rating
- status
- timestamps

### Tabel Settings
- id (PK)
- key (unique)
- value
- timestamps

### Tabel Newsletters
- id (PK)
- email (unique)
- is_active
- timestamps


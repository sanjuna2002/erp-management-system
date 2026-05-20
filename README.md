# ERP Management System

## Project Overview

This project is a simple ERP Management System developed using:

- PHP
- MySQL
- Bootstrap 5
- JavaScript

The system includes:

- Customer Management
- Item Management
- Item Categories
- Item Sub Categories
- Invoice Management
- Reports Module

---

# Features

## Customer Module
- Add Customer
- Edit Customer
- Delete Customer
- View Customer List
- Form Validation

## Item Module
- Add Items
- Edit Items
- Delete Items
- Manage Categories
- Manage Sub Categories

## Invoice Module
- Create Invoices
- Store Invoice Items
- View Invoice List

## Reports
### Invoice Report
- Search by Date Range
- View Invoice Details

### Invoice Item Report
- Search by Date Range
- View Item Details Per Invoice

### Item Report
- View Item Summary

---

# Assumptions Made

- One invoice contains one item entry for simplicity.
- Bootstrap CDN is used instead of local assets.
- Localhost environment is used.
- MySQL database name is: erp_system

- Auto increment IDs are used for all tables.
- Foreign keys are used to maintain relationships.

---

# Technologies Used

- PHP
- MySQL
- Bootstrap 5
- HTML5
- JavaScript

---

# How To Setup Project

## Step 1 — Install WAMP/XAMPP

Install:
- WAMP Server OR
- XAMPP

---

## Step 2 — Place Project

Copy the project folder:

erp_system

into:

### WAMP

```text
C:/wamp64/www/
```

OR

### XAMPP

```text
C:/xampp/htdocs/
```

---

## Step 3 — Start Apache & MySQL

Open:
- WAMP/XAMPP Control Panel

Start:
- Apache
- MySQL

---

## Step 4 — Create Database

Open browser:

```text
http://localhost/phpmyadmin
```

Create database:

```sql
erp_system
```

---

## Step 5 — Import Database

Open SQL tab and run the provided SQL queries.

This will create:
- customers
- items
- invoices
- invoice_items
- item_categories
- item_sub_categories

tables with sample data.

---

## Step 6 — Configure Database

Open:

```text
config/database.php
```

Update database credentials if needed.

Example:

```php
<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "erp_system"
);

?>
```

---

## Step 7 — Run Project

Open browser:

```text
http://localhost/erp_system
```

---

# Folder Structure

```text
erp_system/
│
├── config/
├── includes/
├── modules/
│   ├── customer/
│   ├── item/
│   ├── invoices/
│   └── reports/
│
├── index.php
└── README.md


---

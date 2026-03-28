# Business Management App

**Author:** SAIKIRAN KUTIKUPPALA

## Overview

This is a simple PHP/MySQL business management application designed to run inside XAMPP. It is built to manage customers, products, daily delivery entries, payments, and reporting. Although the original version was created for a milk delivery business, the app is intentionally generic and can support any similar small business workflow such as groceries, bakery deliveries, beverage distribution, stationery, or recurring product services.

## Key Features

- Admin and agent user roles with separate interfaces
- Admin dashboard with daily, monthly, and historical sales summaries
- Customer management with add and archive (soft delete)
- Product management with add and archive
- User management for admin and agent accounts
- Daily delivery entry interface for agents
- View and delete daily entries by date
- Payment recording and payment history per customer
- Monthly customer reports with printable invoice-style view
- Archive and restore functionality for customers and products
- Lightweight PHP + MySQL architecture for XAMPP compatibility

## Use Cases

This project is useful for any small business that needs:

- customer-based deliveries or orders
- tracked product quantities and prices per day
- sales tracking and month-over-month comparisons
- payment reconciliation and outstanding balances
- printable monthly customer statements

Examples:

- milk delivery service
- grocery or produce delivery
- bakery / food delivery
- water delivery
- small retail inventory deliveries
- service-based recurring orders

## Installation

1. Place this project folder inside your XAMPP `htdocs` directory. For example:
   - `C:\xampp\htdocs\business`

2. Start Apache and MySQL from the XAMPP Control Panel.

3. Import the database schema into MySQL:
   - Open `http://localhost/phpmyadmin`
   - Click `Import`
   - Choose `db.sql`
   - Run the import

4. Open the application in your browser:
   - `http://localhost/business/index.php`

5. Create default users by running the helper script once:
   - Visit `http://localhost/business/create_user.php`
   - This will insert default `admin` and `agent` accounts
   - Delete `create_user.php` after you see the success message for security

## Default Login Credentials

- Admin:
  - Username: `admin`
  - Password: `admin123`
- Agent:
  - Username: `agent`
  - Password: `agent123`

## Workflow

### Admin

The admin user can:

- view the main dashboard for sales and revenue
- manage active customers and products
- manage application users
- record customer payments
- generate detailed monthly customer reports
- restore archived customers and products

### Agent

The agent user can:

- add daily delivery/order entries for active customers and products
- view entries by date
- remove incorrect entries

## Database Structure

The application uses the `business` MySQL database with these main tables:

- `users` - login accounts and roles
- `customers` - customer records
- `products` - product catalog and pricing
- `daily_entries` - daily delivery/order records
- `payments` - customer payment history

## Important Notes

- The database connection is configured in `config/db.php`.
- By default, the app connects using `localhost`, MySQL user `root`, and no password.
- If your XAMPP MySQL root account uses a password, update `config/db.php` accordingly.
- `customers` and `products` are archived using `is_active` rather than hard deletion.
- `create_user.php` should be removed after initial setup to prevent security exposure.

## File Structure

- `index.php` — entry page and login redirect
- `auth/` — login, logout, and session validation
- `admin/` — admin area pages
- `agent/` — entry and view pages for agents
- `config/db.php` — MySQL connection and schema patch support
- `templates/` — shared header, footer, and styles
- `db.sql` — database schema file

## Author

SAIKIRAN KUTIKUPPALA

---

This document describes the setup, functionality, and main use cases for the Business app.
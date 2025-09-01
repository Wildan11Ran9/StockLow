# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel-based food inventory management system ("Inventaris Makanan") built with PHP 8.2+ and Laravel 11. The system manages food items, categories, transactions (stock in/out), menus, and generates various reports including stock cards and daily/weekly summaries.

## Key Technologies & Dependencies

- **Backend**: Laravel 11 with PHP 8.2+
- **Frontend**: Bootstrap 5, Tailwind CSS, Vite
- **Database**: SQLite (database.sqlite)
- **Key Packages**: 
  - `laravel/ui` for authentication scaffolding
  - `maatwebsite/excel` for Excel exports
  - `barryvdh/laravel-dompdf` for PDF generation

## Development Commands

### Start Development Environment
```bash
composer run dev
```
This starts all services concurrently: PHP server, queue worker, logs, and Vite dev server.

### Individual Commands
- **Install dependencies**: `composer install` and `npm install`
- **Start PHP server**: `php artisan serve`
- **Asset building**: `npm run dev` (development) or `npm run build` (production)
- **Database setup**: `php artisan migrate` and `php artisan db:seed`
- **Tests**: `vendor/bin/phpunit` or `php artisan test`
- **Code formatting**: `vendor/bin/pint` (Laravel Pint)

## Core Architecture

### Models & Relationships
- **User**: Has role-based access (admin/user), creates transactions and menus
- **Category**: Organizes items into food categories  
- **Item**: Core inventory entity with initial stock, price, unit
- **Transaction**: Stock movements (in/out) linked to items and users
- **Menu**: Recipe-like entities that can process multiple items at once
- **MenuItem**: Junction table linking menus to items with quantities

### Key Business Logic
- **Stock Calculation**: Current stock = initial_stock + total_in - total_out
- **Stock Cards**: Historical transaction view for items with running balances
- **Role-Based Access**: Admin middleware restricts categories, menus, and reports
- **Menu Processing**: Batch stock operations that affect multiple items

### Controllers & Routes Structure
- Public routes redirect to login (registration disabled)
- Authenticated routes: items, transactions, dashboard
- Admin-only routes: categories, menus, reports
- Quick transaction routes for fast stock in/out operations

### Database Schema
- Uses SQLite with migrations in `database/migrations/`
- Decimal fields for precise stock/price calculations (15,2 precision)
- Foreign key constraints with cascade deletes
- Items cannot be deleted if they have associated transactions

### View Organization
- Blade templates in `resources/views/`
- Bootstrap-based responsive design
- PDF report templates in `reports/pdf/`
- Modular layouts with shared app.blade.php

## Testing & Code Quality

- PHPUnit configured for Feature and Unit tests
- Laravel Pint for code style formatting
- Tests use array cache and sync queue drivers
- Separate test environment configuration in phpunit.xml

# GoodEarth — Real Estate Listing Management System

GoodEarth is a database-driven real estate listing management
application developed using Laravel for the EEI3347 Web Technology
Mini Project at the Open University of Sri Lanka.

**Tagline:** Find Your Place. Feel at Home.

## Features

- User registration, login and logout
- Secure password hashing and authentication
- User-specific property management
- Create, view, edit and delete property listings
- Multiple property photograph uploads
- Gallery image removal and primary photo selection
- Interactive photo gallery
- Category, location and price filters
- Sale and rental property listings
- Price sorting and pagination
- Wishlist management
- Google Maps location links
- Personal dashboard with property statistics
- Responsive light and dark themes

## Technology Stack

- Laravel 13
- PHP 8.4
- MySQL 8
- Blade Templates
- Bootstrap 5
- JavaScript
- HTML5 and CSS3

## Installation

1. Clone the repository.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Configure your MySQL database credentials.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate`.
7. Run `php artisan storage:link`.
8. Run `php artisan serve`.

Create an account to start publishing properties.

## Security

The application implements authentication, authorization,
input validation, password hashing, CSRF protection,
and ownership-based property management.

## Academic Project

Module: EEI3347 — Web Technology

Programme: Bachelor of Software Engineering

Institution: The Open University of Sri Lanka

Academic Year: 2025/2026

## Notes

This repository contains application source code.
Local `.env` files, real user records, database backups,
and other sensitive files are not included.

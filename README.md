# Multi-Tenant Hotel Management System

A web-based hotel management platform built with Laravel that allows multiple hotels to manage their operations independently through a centralized multi-tenant architecture.

## Features

- **Multi-Tenancy:** Independent hotel environments and data isolation.
- **Hotel Management:** Centralized hotel registration and management.
- **Room Management:** Manage room types, availability, and pricing.
- **Reservation Management:** Handle guest bookings and reservations.
- **Role-Based Access Control:** Separate permissions for Super Admin, Hotel Admin, Receptionist, Housekeeping, and Guests.
- **Dynamic Pricing:** Adjust room prices based on occupancy, seasons, and weekends.
- **AI-Powered Forecasting:** Generate demand and occupancy forecasts.
- **Reports & Exports:** Export reports in Excel and PDF formats.

## Tech Stack

- **Backend:** PHP, Laravel 12
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL
- **Multi-Tenancy:** Stancl/Tenancy
- **AI Integration:** Google Gemini API

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/keshavchaudhary798/Multi-Tenant-Hotel-Management-In-Laravel.git
cd Multi-Tenant-Hotel-Management-In-Laravel
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database credentials and other environment variables in `.env`.

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Start the development server

```bash
npm run dev
php artisan serve
```

## Project Status

Developed as an academic final-year project for the Bachelor of Computer Applications (BCA) program.

## Authors
- Keshav Raj Chaudhary

## License

This project is developed for academic purposes.

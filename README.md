# 🏋️ GYM GLADIATOR — Gym Management System

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![SQL Server](https://img.shields.io/badge/SQL%20Server-PDO%20sqlsrv-CC2927?logo=microsoftsqlserver&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Architecture](https://img.shields.io/badge/Data%20Layer-Stored%20Procedures-0D6EFD)

A full-stack **Gym Management System** built with **PHP (PDO `sqlsrv`)**, **Microsoft SQL Server**, and **Bootstrap 5**, designed around a **Stored Procedure–driven** data access layer for member management, class scheduling, trainer assignments, and membership subscriptions.

---

## Features

### Member Portal
- **Browse Classes:** View available fitness classes (Yoga, HIIT, Pilates, Strength, etc.), inspect class details, and check live booking counts
- **Membership Plans:** Explore monthly, quarterly, semi-annual, and yearly membership tiers and enroll in a plan (`memberships/join.php`)
- **Member Dashboard:** View profile details, active membership plan & expiration date, and booking history (`users/dashboard.php`)
- **Class Bookings:** Book classes and cancel existing reservations (`actions/cancel_booking.php`)
- **Authentication:** Session-based member login (`auth/login.php`)

### Admin Panel (`/GYM/admin-panel`)
- **Analytics Overview:** Real-time dashboard metrics for total members, classes, active trainers, plan types, and bookings
- **Members & Subscriptions:** Add or remove members and assign membership subscriptions directly (`assign-subscription.php`)
- **Classes CRUD:** Create, edit, and delete gym classes with image uploads
- **Trainers & Assignments:** Manage trainers and view/manage trainer class assignments (`trainer-assignments.php`)
- **Bookings Management:** Monitor and manage member class bookings

---

## Tech Stack

- **Backend:** PHP 8+ with Microsoft SQL Server PDO driver (`pdo_sqlsrv`)
- **Database:** Microsoft SQL Server (`GymDB`) using **24 T-SQL Stored Procedures** (`sp_App*`) for clean separation of business logic and security
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Font Awesome, Google Fonts (`Poppins`)

---

## Project Structure

```text
Gym-management-system/
└── GYM/
    ├── index.php                     # Public homepage
    ├── config/
    │   └── config.php                # SQL Server PDO connection (GymDB) & URL constants
    ├── auth/                         # Member login & logout
    ├── classes/                      # Class catalog & details/booking
    ├── memberships/                  # Membership plans & subscription signup
    ├── users/                        # Member dashboard (profile, active plan, bookings)
    ├── actions/                      # Booking cancellation endpoint
    ├── includes/                     # Shared navbar header & footer
    ├── images/                       # Class, membership, and trainer imagery
    ├── css/ & assets/                # Custom stylesheets
    └── admin-panel/
        ├── index.php                 # Admin KPI dashboard & quick actions
        ├── members-admins/           # Add/list/delete members & assign subscriptions
        ├── classes-admins/           # Classes CRUD
        ├── trainers-admins/          # Trainers CRUD & trainer assignments
        ├── memberships-admins/       # Membership plans CRUD
        └── bookings-admins/          # Manage class bookings
```

---

## Database Layer (SQL Server Stored Procedures)

All application reads and writes execute parameterized T-SQL stored procedures in `GymDB`:

<details>
<summary><strong>View all 24 Stored Procedures referenced by the app</strong></summary>

- **Authentication & Member Portal:** `sp_AppLoginByEmail`, `sp_AppGetMemberProfile`, `sp_AppGetMemberActiveSubscription`, `sp_AppGetMemberBookings`, `sp_AppCheckUserBooking`, `sp_AppAddBooking`, `sp_AppDeleteBooking`
- **Catalog & Subscriptions:** `sp_AppGetAllClassesForIndex`, `sp_AppGetClassDetails`, `sp_AppGetClassBookingCount`, `sp_AppGetAllMembershipTypes`, `sp_AppGetMembershipDetails`, `sp_AppProcessSubscription`, `sp_AppGetTrainerSchedule`
- **Admin Dashboard & Management:** `sp_AppAdminGetStats`, `sp_AppAdminGetAllMembers`, `sp_AppAddMember`, `sp_AppDeleteMember`, `sp_AppAdminGetAllClasses`, `sp_AppDeleteClass`, `sp_AppAdminGetAllTrainers`, `sp_AppDeleteTrainer`, `sp_AppAdminGetTrainerAssignments`, `sp_AppAdminGetBookings`

</details>

---

## Getting Started (Local Setup)

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + PHP 8+)
- **Microsoft SQL Server** (Express or Developer Edition) + SQL Server Management Studio (SSMS)
- **Microsoft Drivers for PHP for SQL Server** (`php_pdo_sqlsrv` enabled in `php.ini`)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/tahasammoury/Gym-management-system.git
   ```

2. **Place the `GYM` folder in your web root**
   - Copy `GYM/` into `C:\xampp\htdocs\GYM` (so the app is served at `http://localhost/GYM`).

3. **Configure SQL Server**
   - Ensure SQL Server is running with a database named `GymDB` and the required `sp_App*` stored procedures created.
   - Update `GYM/config/config.php` with your SQL Server host, login, and password:
     ```php
     $dsn  = "sqlsrv:Server=localhost;Database=GymDB;Encrypt=yes;TrustServerCertificate=yes";
     $user = "YOUR_SQL_LOGIN";
     $pass = "YOUR_SQL_PASSWORD";
     ```

4. **Start Apache and open the app**
   - **Member Site:** http://localhost/GYM
   - **Admin Panel:** http://localhost/GYM/admin-panel

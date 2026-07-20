<div align="center">

# 🚗 Car Rental Management System

### *PHP & MySQL Web Application for Online Car Rentals*

[![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1.svg)](https://mysql.com)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26.svg)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6.svg)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E.svg)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Completed-success.svg)]()

</div>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Technology Stack](#-technology-stack)
- [System Architecture](#-system-architecture)
- [Database Design](#-database-design)
- [Installation](#-installation)
- [Screenshots](#-screenshots)
- [Project Structure](#-project-structure)
- [Workflow](#-workflow)
- [Future Improvements](#-future-improvements)

---

## 🎯 Overview

**Car Rental Management System** is a full-stack web application that enables customers to browse, book, and rent cars online while providing administrators with a comprehensive dashboard to manage vehicles, bookings, users, and payments.

> **Project Type:** College Mini Project  
> **Architecture:** Client-Server (3-Tier)  
> **Stack:** HTML, CSS, JavaScript, PHP, MySQL  
> **Server:** XAMPP (Apache + MySQL)

---

## ✨ Features

### 👤 Customer Features

| Feature | Description |
|---------|-------------|
| **Registration** | Create account with personal details & license info |
| **Login** | Secure authentication with session management |
| **Browse Cars** | View available vehicles with images, specs, and pricing |
| **Book Car** | Select pickup location, date, duration, and destination |
| **Auto Price Calc** | System calculates return date and total price automatically |
| **Make Payment** | Pay via card (card number, expiry, CVV) |
| **Track Status** | View booking status: UNDER PROCESSING → APPROVED → RETURNED |
| **Cancel Booking** | Cancel reservation before approval |
| **Return Car** | Initiate car return process |
| **Submit Feedback** | Share experience and comments |

### 🛡️ Admin Features

| Feature | Description |
|---------|-------------|
| **Secure Login** | Separate admin authentication |
| **Dashboard** | Overview of all system activities |
| **Add Cars** | Add new vehicles with images and specifications |
| **Delete Cars** | Remove vehicles from inventory |
| **Manage Users** | View all registered customers |
| **Approve Bookings** | Review and approve/reject rental requests |
| **Manage Returns** | Mark cars as returned after inspection |
| **View Feedback** | Read customer comments and reviews |
| **Monitor Availability** | Track which cars are available/rented |

---

## 🏗️ Technology Stack

### Frontend
- **HTML5** — Page structure and semantic markup
- **CSS3** — Styling and responsive design
- **JavaScript** — Client-side interactivity and validation

### Backend
- **PHP** — Server-side scripting, business logic, database interaction

### Database
- **MySQL** — Relational database for storing all application data

### Server Environment
- **XAMPP** — Apache (web server) + MySQL (database) + PHP

---

## 🏛️ System Architecture

```
┌─────────────────────────────────────────┐
│         Presentation Layer              │
│  HTML / CSS / JavaScript                │
│  • index.php, register.php              │
│  • booking.php, payment.php             │
│  • admindash.php, adminbook.php         │
└─────────────────┬───────────────────────┘
                  │
┌─────────────────▼───────────────────────┐
│         Business Logic Layer            │
│  PHP                                    │
│  • User authentication                  │
│  • Booking processing                   │
│  • Payment handling                     │
│  • Admin operations                     │
└─────────────────┬───────────────────────┘
                  │
┌─────────────────▼───────────────────────┐
│           Data Layer                    │
│  MySQL Database (carproject)            │
│  • admin, users, cars                   │
│  • booking, payment, feedback           │
└─────────────────────────────────────────┘
```

---

## 🗄️ Database Design

### Database Name: `carproject`

### Entity-Relationship Diagram

```
┌─────────┐       ┌──────────┐       ┌─────────┐
│  users  │       │ booking  │       │  cars   │
├─────────┤       ├──────────┤       ├─────────┤
│ EMAIL   │◀─────▶│ EMAIL    │       │ CAR_ID  │
│ FNAME   │       │ CAR_ID   │──────▶│ CAR_ID  │
│ LNAME   │       │ BOOK_ID  │       │ CAR_NAME│
│ LICENSE │       │ BOOK_DATE│       │ PRICE   │
│ PHONE   │       │ PRICE    │       │ AVAILABLE│
│ GENDER  │       │ STATUS   │       └─────────┘
└─────────┘       └────┬─────┘
                       │
                       ▼
                ┌──────────┐
                │  payment │
                ├──────────┤
                │ PAY_ID   │
                │ BOOK_ID  │
                │ CARD_NO  │
                │ PRICE    │
                └──────────┘
```

### Tables

#### 1. `admin` — Admin Credentials

| Field | Type | Description |
|-------|------|-------------|
| ADMIN_ID | VARCHAR | Primary Key (default: "ADMIN") |
| ADMIN_PASSWORD | VARCHAR | Hashed password (default: "ADMIN") |

#### 2. `users` — Customer Information

| Field | Type | Description |
|-------|------|-------------|
| FNAME | VARCHAR | First name |
| LNAME | VARCHAR | Last name |
| EMAIL | VARCHAR | Primary Key, unique identifier |
| LICENSE | VARCHAR | Driver's license number |
| PHONE_NUMBER | VARCHAR | Contact number |
| PASSWORD | VARCHAR | Hashed password |
| GENDER | VARCHAR | Male/Female/Other |

#### 3. `cars` — Vehicle Inventory

| Field | Type | Description |
|-------|------|-------------|
| CAR_ID | INT | Primary Key, auto-increment |
| CAR_NAME | VARCHAR | Vehicle model name |
| FUEL_TYPE | VARCHAR | Petrol/Diesel/Electric |
| CAPACITY | INT | Seating capacity |
| PRICE | DECIMAL | Rental price per day |
| CAR_IMG | VARCHAR | Image file path |
| AVAILABLE | VARCHAR | "YES" or "NO" |

#### 4. `booking` — Rental Requests

| Field | Type | Description |
|-------|------|-------------|
| BOOK_ID | INT | Primary Key, auto-increment |
| CAR_ID | INT | Foreign Key → cars |
| EMAIL | VARCHAR | Foreign Key → users |
| BOOK_PLACE | VARCHAR | Pickup location |
| BOOK_DATE | DATE | Rental start date |
| DURATION | INT | Number of rental days |
| PHONE_NUMBER | VARCHAR | Contact for pickup |
| DESTINATION | VARCHAR | Drop-off location |
| RETURN_DATE | DATE | Auto-calculated end date |
| PRICE | DECIMAL | Total rental cost |
| BOOK_STATUS | VARCHAR | UNDER PROCESSING / APPROVED / REJECTED / RETURNED |

#### 5. `payment` — Payment Records

| Field | Type | Description |
|-------|------|-------------|
| PAY_ID | INT | Primary Key, auto-increment |
| BOOK_ID | INT | Foreign Key → booking |
| CARD_NO | VARCHAR | Card number |
| EXP_DATE | VARCHAR | Expiry date (MM/YY) |
| CVV | VARCHAR | 3-digit security code |
| PRICE | DECIMAL | Amount paid |

#### 6. `feedback` — Customer Reviews

| Field | Type | Description |
|-------|------|-------------|
| FED_ID | INT | Primary Key, auto-increment |
| EMAIL | VARCHAR | Foreign Key → users |
| COMMENT | TEXT | Customer feedback message |

---

## ⚙️ Installation

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) installed
- Web browser (Chrome, Firefox, Edge)

### Setup Steps

```bash
# 1. Clone or download the project
git clone https://github.com/yourusername/car-rental-system.git

# 2. Move to XAMPP htdocs folder
mv car-rental-system /opt/lampp/htdocs/          # Linux
mv car-rental-system C:\xampp\htdocs\         # Windows

# 3. Start XAMPP Control Panel
#    - Start Apache
#    - Start MySQL

# 4. Import database
#    - Open phpMyAdmin: http://localhost/phpmyadmin
#    - Create database: carproject
#    - Import: database/carproject.sql

# 5. Configure database connection
#    - Edit connection.php with your credentials
#    - Default: host=localhost, user=root, password='', db=carproject

# 6. Access the application
#    - User site: http://localhost/car-rental-system/
#    - Admin: http://localhost/car-rental-system/adminlogin.php
```

### Default Admin Credentials

| Field | Value |
|-------|-------|
| Username | `ADMIN` |
| Password | `ADMIN` |

---

## 📸 Pages Overview

### Customer Pages

| Page | URL | Description |
|------|-----|-------------|
| **Home** | `index.php` | Landing page with featured cars |
| **Register** | `register.php` | New user registration form |
| **Booking** | `booking.php` | Car selection and booking form |
| **Payment** | `payment.php` | Card payment processing |
| **Car Details** | `cardetails.php` | Detailed car information |
| **Cancel** | `cancelbooking.php` | Booking cancellation |

### Admin Pages

| Page | URL | Description |
|------|-----|-------------|
| **Login** | `adminlogin.php` | Admin authentication |
| **Dashboard** | `admindash.php` | System overview and metrics |
| **Vehicles** | `adminvehicle.php` | Manage car inventory |
| **Add Car** | `addcar.php` | Add new vehicle |
| **Users** | `adminusers.php` | View registered customers |
| **Bookings** | `adminbook.php` | Manage rental requests |
| **Returns** | `adminreturn.php` | Process car returns |
| **Approve** | `approve.php` | Approve/reject bookings |

---

## 🔄 Workflow

### Customer Journey

```
┌─────────────┐
│  Register   │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│    Login    │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Browse Cars │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Book a Car  │
└──────┬──────┘
       │
       ▼
┌─────────────┐     ┌─────────────┐
│   Payment   │────▶│   Receipt   │
└─────────────┘     └─────────────┘
       │
       ▼
┌─────────────┐
│ Use the Car │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│   Return    │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│   Feedback  │
└─────────────┘
```

### Booking Status Flow

```
[Book Car]
    │
    ▼
┌─────────────────┐
│ UNDER PROCESSING│◀──── Admin reviews
└────────┬────────┘
         │
    ┌────┴────┐
    ▼         ▼
┌───────┐ ┌─────────┐
│APPROVED│ │REJECTED │
└───┬───┘ └─────────┘
    │
    ▼
┌─────────┐
│  PAID   │
└────┬────┘
     │
     ▼
┌─────────┐
│RETURNED │
└─────────┘
```

---

## 📁 Project Structure

```
car-rental-system/
│
├── index.php              # Homepage - browse available cars
├── register.php           # User registration
├── booking.php            # Car booking form
├── payment.php            # Payment processing
├── cardetails.php         # Car detail view
├── cancelbooking.php      # Cancel reservation
│
├── adminlogin.php         # Admin login page
├── admindash.php          # Admin dashboard
├── addcar.php             # Add new vehicle
├── adminvehicle.php       # Manage vehicles
├── deletecar.php          # Remove vehicle
├── adminusers.php         # View all users
├── adminbook.php          # Manage bookings
├── approve.php            # Approve/reject booking
├── adminreturn.php        # Process returns
│
├── connection.php         # Database connection
├── process.php            # Backend processing logic
├── upload.php             # Image upload handler
│
├── database/
│   └── carproject.sql     # Database schema & seed data
│
├── css/                   # Stylesheets
├── images/                # Car images & assets
├── feedback/              # Feedback storage
│
├── .gitignore             # Git ignore rules
└── README.md              # This file
```

---

## 🔒 Security Considerations

> ⚠️ **Note:** This is an educational project. For production use, consider the following improvements:

| Current | Recommended |
|---------|-------------|
| MD5 password hashing | `password_hash()` with bcrypt |
| Hardcoded admin credentials | Environment variables or database storage |
| Plain text card storage | Tokenization (Stripe/PayPal integration) |
| Basic input validation | Prepared statements + CSRF tokens |
| No framework | Laravel/CodeIgniter for structure |

---

## 🚀 Future Improvements

- [ ] **Payment Gateway Integration** — Stripe, PayPal, or Razorpay
- [ ] **Email Notifications** — Booking confirmations, reminders
- [ ] **Search & Filter** — Advanced car search with filters
- [ ] **Rating System** — Customer ratings for cars
- [ ] **Multi-location** — Support for multiple pickup/drop-off points
- [ ] **Mobile App** — React Native or Flutter companion app
- [ ] **Analytics Dashboard** — Charts and reports for admin
- [ ] **API Development** — RESTful API for third-party integration

---

## 🎓 Acknowledgments

- **Project Type:** College Mini Project
- **Technologies:** PHP, MySQL, HTML, CSS, JavaScript
- **Environment:** XAMPP
- **Architecture:** Three-tier client-server

---

<div align="center">

**⭐ Star this repo if you found it helpful!**

</div>

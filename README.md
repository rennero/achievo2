# 🏆 ACHIEVO — Competition Discovery Platform

**ACHIEVO** is a web-based competition discovery platform designed to help students find and explore various competitions and academic opportunities across Indonesia. The platform centralizes competition information from different sources into one accessible website.

ACHIEVO provides a public interface for discovering competitions and a private admin dashboard for managing competition listings.

## ✨ Features

- **Dashboard** — View and manage competition information through an admin dashboard.
- **Competition Discovery** — Browse available competitions from various fields.
- **Search Competition** — Find competitions by name.
- **Category Filtering** — Filter competitions based on specific categories.
- **Competition Details** — View detailed information about each competition.
- **Poster Management** — Upload and display competition posters.
- **Competition Management** — Add, view, update, and delete competition listings.
- **Admin Authentication** — Secure administrator login with session-based authentication.
- **Database Integration** — Store and manage competition and administrator data using MySQL.

## 🛠️ Tech Stack

| Technology | Usage |
|---|---|
| PHP Native | Backend development |
| MySQL | Relational database |
| PDO | Database connectivity |
| HTML5 | Website structure |
| CSS3 | Styling and layout |
| JavaScript | Frontend interactions |
| Lucide Icons | Interface icons |

## 📂 Project Structure

```text
ACHIEVO/
├── admin/
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   ├── competitions/
│   │   ├── create.php
│   │   ├── edit.php
│   │   └── delete.php
│   ├── includes/
│   │   ├── bootstrap.php
│   │   └── layout.php
│   ├── dashboard.php
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
├── config/
│   ├── app.php
│   └── database.php
├── includes/
│   ├── category-section.php
│   ├── competition-card.php
│   ├── navbar.php
│   └── search-bar.php
├── services/
│   └── CompetitionService.php
├── detail.php
├── index.php
├── search.php
└── README.md
```

## 🚀 Getting Started

### 1. Clone Repository

```bash
git clone https://github.com/rennero/achievo2.git
```

### 2. Navigate to Project

```bash
cd achievo2
```

### 3. Configure Database

Create a MySQL database named:

```sql
CREATE DATABASE achievo_db;
```

### 4. Configure Database Connection

Open the following file:

```text
config/database.php
```

Configure your MySQL connection:

- Host
- Port
- Database name
- Username
- Password

### 5. Start MySQL Server

Make sure your MySQL service is running through XAMPP or another local server environment.

### 6. Start Development Server

```bash
php -S localhost:8000
```

Open the application in your browser:

**Public Website**

http://localhost:8000/

**Admin Dashboard**

http://localhost:8000/admin/login.php

Use the administrator account configured in the database.

## 🗄️ Database

The application uses **MySQL** with **PDO** for database operations.

Main database tables:

- **competitions** — Stores competition information, categories, posters, registration fees, formats, and other details.
- **admins** — Stores administrator accounts, hashed passwords, and roles.

## 📚 Competition Categories

ACHIEVO provides 10 competition categories:

1. Programming & Hackathon
2. Cyber Security & CTF
3. UI/UX Design
4. Data Science
5. Artificial Intelligence
6. Robotics & IoT
7. Game Development
8. Business & Startup
9. Scientific Writing
10. Technology Innovation

## 🎯 Project Goals

This project aims to make competition information more accessible to students across Indonesia by providing a centralized platform for discovering academic, creative, and technology-related competitions.

## 🔐 Security

- PDO prepared statements for database queries.
- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.
- Session-based administrator authentication.
- Input validation and HTML output escaping.
- Competition poster upload validation.

## 📌 Project Status

**Development Status:** Functional Prototype.

Core features, including database integration, administrator authentication, competition management, and CRUD operations, have been implemented.

## 👨‍💻 Developer

**ACHIEVO — Competition Discovery Platform**

GitHub Repository:  
https://github.com/rennero/achievo2

---

*Discover opportunities. Explore competitions. Achieve more.*

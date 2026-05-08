

# 🏫 School Management CRUD

![PHP](https://img.shields.io/badge/PHP-4F5B93?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00618A?style=flat&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=flat&logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/Status-In%20Development-1D9E75?style=flat)
![License](https://img.shields.io/badge/License-MIT-gray?style=flat)

> A simple **Student Management CRUD** system built with PHP & MySQL.  
> This project is created as a **learning resource** for junior students to understand the basics of CRUD operations in web development.

---

## 📖 About

This project is a web-based **Student Management System** that demonstrates the fundamentals of **CRUD** (Create, Read, Update, Delete) operations using PHP and MySQL. It is designed to be simple, readable, and easy to follow — making it ideal as a teaching tool for beginners.

The UI is powered by the [Gentelella Admin Template](https://github.com/ColorlibHQ/gentelella), a clean Bootstrap-based admin dashboard.

---

## ✨ Features

- 📋 **Student Module** — Add, view, edit, and delete student data
- 🧭 **Sidebar Navigation** — Clean layout with top nav, sidebar, and footer
- 🗄️ **MySQL Database** — Simple relational database integration
- 📐 **Template-based Layout** — Reusable PHP layout partials

---

## 🛠 Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Server-side scripting |
| MySQL | Database |
| HTML / CSS | Structure & styling |
| JavaScript | Client-side interaction |
| Gentelella | Admin UI template |
| Bootstrap | CSS framework |

---

## 📁 Project Structure

```
escola/
├── admin/                              # UI layout & assets
│   ├── css/                            # stylesheets
│   ├── images/                         # image assets
│   ├── js/                             # javascript files
│   ├── template/                       # reusable layout partials
│   │   ├── sidebar.php                 # sidebar navigation
│   │   ├── nav_top.php                 # top navigation bar
│   │   ├── footer.php                  # page footer
│   │   └── logical_content.php         # main content wrapper
│   └── media.php                       # main layout loader (sidebar + layout)
├── build/                              # compiled assets (css & js)
├── src/                                # source scss & js
├── vendors/                            # third-party libraries
└── index.php                           # entry point
```

### 🔄 Render Flow

```
index.php
  └── media.php
        ├── template/nav_top.php
        ├── template/sidebar.php
        ├── [template/logical_content.php]
        └── template/footer.php
```

---

## 🚀 Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) or any local PHP server
- PHP >= 8.0
- MySQL

### Installation

```bash
# 1. Clone this repository
git clone https://github.com/your-username/school-management-crud.git

# 2. Move to your XAMPP htdocs folder
cp -r school-management-crud /xampp/htdocs/

# 3. Start Apache & MySQL in XAMPP

# 4. Import the database
#    Open phpMyAdmin → Create new database → Import escola.sql

# 5. Open in your browser
http://localhost/school-management-crud/
```

---

## 🧑‍🏫 For Students (Learning Guide)

This project is structured to help you learn CRUD step by step. Here's what to focus on:

| Step | File | What You'll Learn |
|------|------|-------------------|
| 1 | `index.php` | How the entry point works |
| 2 | `admin/media.php` | How layout is loaded with PHP includes |
| 3 | `admin/template/` | How to build reusable layout components |

> 💡 **Tip:** Start by reading `index.php` and trace how each file connects to the next.

---

## 📄 License

This project is open source under the [MIT License](LICENSE).  
Feel free to use, modify, and share for learning purposes.

---

<p align="center">by Abinda &nbsp;·&nbsp; Timor-Leste 🇹🇱</p>

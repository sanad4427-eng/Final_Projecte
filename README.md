# LIMU University Management System

A simple University Management System built using **Laravel Framework**.  
This project focuses on managing **Departments** and **Courses** with a clear
demonstration of CRUD operations and database relationships.

---

## 📌 Project Overview

This system is designed to manage basic academic data inside a university, such as:
- Departments
- Courses

Each course belongs to a specific department, demonstrating a **One-To-Many** relationship.

---

## 🛠 Technologies Used

- PHP 8.x
- Laravel 12
- MySQL
- Blade Template Engine
- Bootstrap (for UI)
- Git & GitHub

---

## 📂 Main Modules

### 1️⃣ Department Management
- Add new departments
- View departments list
- Delete departments
- Each department can have multiple courses

### 2️⃣ Course Management
- Add new courses
- Assign courses to departments
- Edit course information
- Delete courses
- Each course belongs to one department

---

## 🗄 Database Structure

### Departments Table
- id
- name
- symbol
- created_at
- updated_at

### Courses Table
- id
- name
- code
- credit_hours
- department_id (Foreign Key)
- created_at
- updated_at

---

## 🔗 Database Relationships

- **Department hasMany Courses**
- **Course belongsTo Department**

This relationship is implemented using foreign keys in the database.

---



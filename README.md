# 📚 Digital Library Management System

A Laravel-based web application for managing digital book collections with CRUD functionality, category management, filtering, pagination, and S3-compatible object storage integration.

---

## Features

### Book Management

* Create Book
* View Book List
* Update Book Information
* Delete Book

### Category Management

* Assign books to categories
* Display category information

### Search & Filtering

* Search books by title
* Search books by author
* Filter by category
* Filter by publication year

### Pagination

* Paginated book listing

### Cover Image Management

* Upload book covers to S3-compatible Object Storage
* Store uploaded files in:

```text
2209020150/covers/
```

* Automatically replace old cover images when updating books
* Automatically delete cover images when deleting books

---

## Tech Stack

* Laravel 12
* PHP
* MySQL
* Bootstrap 5
* AWS S3 Compatible Object Storage

---

## Installation

### Clone Repository

```bash
git clone https://github.com/appppppppan/digital-library.git
cd digital-library
```

### Install Dependencies

```bash
composer install
```

### Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Configure:

* Database credentials
* AWS S3 credentials

inside the `.env` file.

### Run Migration and Seeder

```bash
php artisan migrate:fresh --seed
```

### Start Application

```bash
php artisan serve
```

---

## Application URL

```text
http://127.0.0.1:8000/books
```

---

## Implemented Requirements

* ✅ Book CRUD
* ✅ Category Relationship
* ✅ Search Functionality
* ✅ Category Filtering
* ✅ Publication Year Filtering
* ✅ Pagination
* ✅ S3-Compatible Object Storage
* ✅ Automatic Cover Replacement
* ✅ Automatic Cover Cleanup on Delete

---

## Object Storage Structure

```text
2209020150/
└── covers/
    ├── cover1.jpg
    ├── cover2.jpg
    └── ...
```

---

## Author Farhan Fanalty Siregar

**NPM:** 2209020150

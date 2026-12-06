# Book Stall Management (PHP + MySQL CRUD)

A simple, modular CRUD (Create, Read, Update, Delete) web application for managing a book stall inventory with cover image uploads, built with **PHP 7.4**, **MySQL/MariaDB**, and **Bootstrap 5**.

---

## Project Structure

```text
book-stall/
├── includes/
│   ├── header.php    # Shared HTML head, Bootstrap 5 CDN, and top navbar
│   └── footer.php    # Shared closing container and HTML tags
├── uploads/          # Stores uploaded book cover image files
├── db.php            # Reusable MySQLi database connection
├── index.php         # Read: displays all books in a table
├── add.php           # Create: form + image upload + INSERT
├── edit.php          # Update: pre-filled form + optional new image + UPDATE
├── delete.php        # Delete: removes image file and database row
└── README.md
```

---

## Endpoints & What Each Page Does

In PHP, each `.php` file acts directly as a URL endpoint under `http://localhost/php-learning/book-stall/`:

| Endpoint | HTTP Method | CRUD Operation | Description |
| :--- | :--- | :--- | :--- |
| `/index.php` | `GET` | **Read** | Queries `SELECT * FROM books ORDER BY id DESC` and renders all books with cover thumbnails, title, author, price, and Edit/Delete actions. |
| `/add.php` | `GET`, `POST` | **Create** | `GET` shows the Add Book form. `POST` validates inputs and the uploaded image, saves the file to `uploads/`, inserts the record via a prepared statement, and redirects to `index.php`. |
| `/edit.php?id={id}` | `GET`, `POST` | **Update** | `GET` fetches the book by `id` and pre-fills the form. `POST` updates title, author, price, and optionally replaces the cover image (deleting the old file with `unlink()`), then redirects to `index.php`. |
| `/delete.php?id={id}` | `GET` | **Delete** | Fetches the book's `image` path, deletes the file from `uploads/` using `unlink()`, deletes the database row by `id`, and redirects to `index.php`. |

---

## Database Connection & Schema

### Connection (`db.php`)
All pages include `db.php` via `require "db.php";` to connect using **MySQLi (Object-Oriented)**:
- **Host:** `127.0.0.1`
- **User:** `root`
- **Password:** `""` (empty by default in XAMPP)
- **Database:** `book_stall_db`
- **Port:** `3307` (configured on this PC so XAMPP MariaDB does not conflict with `MySQL80` on `3306`)

### Table Schema (`books`)
```sql
CREATE DATABASE IF NOT EXISTS book_stall_db;
USE book_stall_db;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## How Things Work

1. **Modular Layout (`includes/header.php` & `includes/footer.php`):**
   - Bootstrap 5 and the navbar are defined once in `includes/header.php` and included across pages.
   - On `add.php` and `edit.php`, `require "includes/header.php";` is placed *after* the `POST` redirect logic because PHP's `header("Location: index.php")` cannot run after any HTML has been sent to the browser.
2. **Image Handling (`uploads/` + `VARCHAR`):**
   - Forms use `enctype="multipart/form-data"` so uploaded files arrive in `$_FILES["image"]`.
   - `getimagesize()` and extension checks validate that the upload is a real image (`jpg`, `jpeg`, `png`, `gif`).
   - `move_uploaded_file()` stores the actual image file in `uploads/`, while MySQL stores only the relative path (e.g., `uploads/cover.jpg`) as a `VARCHAR(255)`.
   - `index.php` renders each image with `<img src="...">`, and `edit.php` / `delete.php` clean up unused files using `unlink()`.
3. **Security:**
   - **Prepared Statements (`$conn->prepare()` + `bind_param()`):** Prevents SQL injection on `INSERT`, `SELECT`, `UPDATE`, and `DELETE`.
   - **`htmlspecialchars()`:** Escapes output when rendering user data in HTML to prevent Cross-Site Scripting (XSS).
   - **Post/Redirect/Get (`header("Location: index.php"); exit;`):** Prevents duplicate form submissions on browser refresh.

---

## How to Run Locally

1. Open **XAMPP Control Panel** (`C:\xampp\xampp-control.exe`) and start **Apache** and **MySQL** (running on port `3307`).
2. Ensure `book_stall_db` and the `books` table exist in `http://localhost/phpmyadmin/` (using the SQL schema above).
3. Open your browser and visit:
   ```text
   http://localhost/php-learning/book-stall/
   ```

---

## How This PHP Project Differs from Java (Servlets / Spring Boot)

| Aspect | This PHP Project | Java (Servlets / Spring Boot) |
| :--- | :--- | :--- |
| **Execution Model** | Interpreted **per HTTP request** by Apache + PHP. Each request starts fresh, runs the script, and frees memory when done. | Compiled to bytecode (`.class` / `.jar`) and runs inside a **long-lived JVM** (Tomcat / embedded server) in memory. |
| **Routing / Endpoints** | File-based: each `.php` file (`index.php`, `add.php`, `edit.php`) is directly a URL endpoint. | Annotation/config-based: a central controller maps routes (e.g., `@GetMapping("/books")`, `@PostMapping("/books")`). |
| **Build & Reload** | **No compile step.** Save a `.php` file and refresh the browser to see changes immediately. | Requires compiling (`javac` / Maven / Gradle) and restarting or hot-reloading the server. |
| **Database Access** | Uses `mysqli` (or `PDO`) with `prepare()` and `bind_param()` directly in PHP scripts. | Uses **JDBC**, **Spring Data JPA**, or **Hibernate** with connection pools (HikariCP) and entity/repository classes. |
| **UI / Templates** | HTML and PHP (`<?php ... ?>`) can live together in the same `.php` file. | Strict separation: Java controllers return data to template engines (Thymeleaf / JSP) or JSON to a frontend. |
| **Type System** | Dynamically typed (`$price`, `$title` don't need explicit type declarations). | Statically typed (every variable, parameter, and return type is checked at compile time). |

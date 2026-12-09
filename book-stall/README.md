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

---

## Updates & New Features

### v1.1 - Search & Sort (`index.php`)
- **Search by Title or Author:** Added a `GET` search bar (`?search=...`) using SQL `LIKE` with `%` wildcards (`%keyword%`) inside a prepared statement (`WHERE title LIKE ? OR author LIKE ?`).
- **Sort Books:** Added a sort dropdown (`?sort=newest`, `price_asc`, `price_desc`, `title_asc`) mapped through a safe `switch` whitelist into `ORDER BY`.
- **Reset Filter:** Added a **Reset** button that clears query parameters back to `index.php`.

### What I Learned
- **`GET` vs `POST`:** Search and sort use `method="get"` so filters stay in the URL (`index.php?search=monk&sort=price_asc`), making results refreshable and bookmarkable.
- **`name` vs PHP variable:** The HTML `name` attribute (`name="sort"`) sends the user's choice over HTTP to `$_GET["sort"]`; PHP then uses `$sort` to echo `selected` on the matching `<option>` when rendering the page back.
- **Handling invalid URL inputs:** Resetting `$sort = "newest"` inside the `switch` `default:` branch keeps the dropdown synced if someone manually types an invalid `?sort=` value in the URL.
- **Why Prepared Statements stop SQL Injection:** Normal SQL mixes user input directly into the SQL command, allowing characters like `'` or `OR '1'='1'` to alter the query. `prepare()` sends and locks the SQL template (`?`) first, and `bind_param()` sends user input separately as plain data—so user text can never execute as SQL.
- **Why `ORDER BY` uses a `switch` whitelist:** SQL `?` placeholders only work for values, not column names or `ASC`/`DESC`. A `switch` statement ensures only approved `ORDER BY` clauses reach MySQL.

### v1.2 - Live AJAX Search & Sort + Modular Refactor
- **Live Search & Sort (`search_books.php`):** Added an AJAX endpoint that returns only `<tr>` rows as the user types (`onkeyup`) or changes the sort dropdown (`onchange`), updating `#bookTableBody` without a full page reload.
- **Modular Query Helper (`includes/book_queries.php`):** Moved `getBooks($conn, $search, $sort)` into one shared function used by both `index.php` and `search_books.php`.
- **Modular Row Partial (`includes/book_rows.php`):** Moved the `<tr>` HTML loop into one shared partial used by both `index.php` and `search_books.php`.

### What I Learned (v1.2)
- **How AJAX connects two PHP files:** `index.php` does not `require "search_books.php"`; instead, JavaScript (`XMLHttpRequest`) calls `search_books.php?search=...&sort=...` over HTTP in the background and injects `this.responseText` into `<tbody id="bookTableBody">`.
- **Avoiding duplication (DRY):** Extracting SQL queries into `includes/book_queries.php` and table rows into `includes/book_rows.php` keeps both initial page load and AJAX updates using a single source of truth.

### v1.3 - User Authentication (Register, Login, Logout) + Footer
- **Register (`register.php`):** Creates a new user in the `users` table with `password_hash($password, PASSWORD_DEFAULT)` and checks for duplicate usernames.
- **Login & Logout (`login.php`, `logout.php`):** Verifies passwords with `password_verify()`, stores `user_id` and `username` in `$_SESSION`, and clears/destroys the session on logout.
- **Route Protection (`includes/auth.php`):** Modular auth guard included at the top of `add.php`, `edit.php`, and `delete.php` to redirect unauthenticated users to `login.php`.
- **Navbar & Footer (`includes/header.php`, `includes/footer.php`):** Shows logged-in username + Logout (or Login/Register) in the navbar and adds a footer.

### What I Learned (v1.3)
- **How `session_start()` works:** It does not create a new session on every page—if the browser sends a `PHPSESSID` cookie, PHP resumes that existing server-side session file (`C:\xampp\tmp\sess_<id>`).
- **Why sessions are secure:** The browser only holds the random `PHPSESSID` ID, while `user_id` and `username` stay on the server. Faking a `PHPSESSID` in the browser opens an empty session with no `user_id`, so `auth.php` blocks access.
- **Public vs. protected pages:** `index.php` stays public for browsing/searching, while `add.php`, `edit.php`, and `delete.php` require login via `includes/auth.php`.
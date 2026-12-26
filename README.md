
# Library Book Borrowing Log

Mini Project for IT 110 (Web Systems and Technologies).

A Laravel web application that a school librarian can use to manage books and record borrowing and returning transactions. It tracks how many copies of each book are available, who borrowed a book, when it is due, and whether it has been returned or is overdue.

## Group Members

- Uramae Chiu

## Features

**Books**
- View all books with title, author, category, and copies available
- Add, edit, and delete a book
- View a book's details with its full borrowing history

**Borrowing**
- Borrow a book (dropdown shows only books with copies available)
- Return a book with one click
- Borrowing log with status labels: Borrowed, Overdue (highlighted in red), Returned
- Filter the log by status: All, Borrowed, Overdue, Returned

**Business rules enforced**
1. A book cannot be borrowed when no copies are available.
2. The due date must be after today.
3. ISBN must be unique.
4. A book cannot be deleted while it has unreturned borrowings.
5. A borrowing that was already returned cannot be returned again.

## Tech Stack

- PHP 8.2 or higher
- Laravel 12
- PostgreSQL
- Blade templates with Bootstrap 5 (CDN)

## Setup Instructions

### Requirements

- PHP 8.2 or higher with the `pdo_pgsql`, `pgsql`, `intl`, and `openssl` extensions enabled
- Composer
- PostgreSQL

### Steps

1. Clone the repository and go into the project folder:

   ```bash
   git clone https://github.com/EnjelAshe/Book-Borrow-Laravel-Mini-Project.git
   cd Book-Borrow-Laravel-Mini-Project/library-log
   ```

2. Install the dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and generate the app key:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

   On macOS or Linux, use `cp .env.example .env` instead of `copy`.

4. Create an empty PostgreSQL database named `library_log`:

   ```sql
   CREATE DATABASE library_log;
   ```

5. Open `.env` and set your PostgreSQL password:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=library_log
   DB_USERNAME=postgres
   DB_PASSWORD=your_password_here
   ```

6. Create the tables and load the sample data (15 books and 10 borrowings):

   ```bash
   php artisan migrate --seed
   ```

7. Start the development server:

   ```bash
   php artisan serve
   ```

8. Open http://127.0.0.1:8000 in your browser.

## Screenshots

### Books list
![Books list](docs/screenshots/01-books-list.png)

### Add a book (with validation errors)
![Add book](docs/screenshots/02-add-book.png)

### Edit a book
![Edit book](docs/screenshots/03-edit-book.png)

### Book details and borrowing history
![Book details](docs/screenshots/04-book-details.png)

### Borrow a book
![Borrow form](docs/screenshots/05-borrow-form.png)

### Borrowing log
![Borrowing log](docs/screenshots/06-borrowing-log.png)

### Overdue filter
![Overdue filter](docs/screenshots/07-overdue-filter.png)

## Database Design

**books**: id, title, author, isbn (unique), category, copies_available (cannot be negative), timestamps

**borrowings**: id, book_id (foreign key to books), borrower_name, borrower_id_number, borrowed_at, due_date, returned_at (null means not yet returned), timestamps

A Book has many Borrowings, and a Borrowing belongs to a Book.

## Project Structure

```
library-log/
├── app/
│   ├── Http/Controllers/
│   │   ├── BookController.php
│   │   └── BorrowingController.php
│   └── Models/
│       ├── Book.php
│       └── Borrowing.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── books/
│   └── borrowings/
└── routes/web.php
```
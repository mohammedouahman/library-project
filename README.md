# Library Database

Simple system using PHP + MySQL to manage books.

## Features
- Add new books
- Edit existing books
- Delete books
- List all books

## Setup
1. Create a MySQL database named `library_db`.
2. Import the table:
```sql
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    year YEAR NOT NULL,
    genre VARCHAR(100)
);
```
3. Update `db.php` with your MySQL credentials.
4. Run on a local server (XAMPP, WAMP, or LAMP).

## License
MIT

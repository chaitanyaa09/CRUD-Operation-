# DigitalEarn Solution - Student Management System

This is a dynamic web application built to manage student records. It performs full CRUD (Create, Read, Update, Delete) operations, allowing users to register new students, view the list of enrolled students, update their details, and delete records from the database.

The project is designed with a responsive user interface using Bootstrap 5 and is powered by a PHP and MySQL backend.

## Features
* **Create:** Add new student records (Name, Email, Course).
* **Read:** View all students in an organized table format.
* **Update:** Edit existing student details using a dedicated edit page.
* **Delete:** Remove student records permanently from the database.
* **Search/View:** Real-time data fetching from the database.

## Technologies Used
* **Frontend:** HTML, CSS, Bootstrap 5
* **Backend:** PHP
* **Database:** MySQL
* **Server:** Apache (via XAMPP)

## How to Run This Project

To run this project on your local machine, you need XAMPP or any PHP server installed.

### Step 1: Clone the Repository
1.  Download this repository or clone it using Git.
2.  Move the project folder into your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\DIGITALEARN_SOLUTION`).

### Step 2: Configure the Database
1.  Open XAMPP Control Panel and start **Apache** and **MySQL**.
2.  Go to your browser and type `http://localhost/phpmyadmin`.
3.  Create a new database named: `digitalearn_solution`
4.  Click on the "SQL" tab and run the following command to create the table:

```sql
CREATE TABLE students (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(50) NOT NULL
);

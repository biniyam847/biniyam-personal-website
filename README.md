# Personal Portfolio Website

A personal portfolio website showcasing my skills, projects, and experience as a Software Engineering student and Front-End Developer. It includes a PHP and MySQL-powered contact system for receiving and managing messages.

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- Font Awesome
- Google Fonts

## Features

- Responsive portfolio design
- About Me section
- Skills and technologies section
- Projects showcase
- Contact form with server-side validation
- MySQL database integration
- Admin login and session authentication
- Admin dashboard for managing contact messages
- View and delete messages
- CSRF protection for message deletion

## Project Structure

```text
Personal_Portfolio/
├── index.php
├── style.css
├── script.js
├── config/
│   └── database.php
├── backend/
│   └── contact.php
└── admin/
    ├── login.php
    ├── login.css
    ├── messages.php
    ├── messages.css
    ├── messages.js
    ├── view-message.php
    ├── delete-message.php
    └── logout.php
```

## Installation and Setup

1. Install and run WampServer.
2. Clone or download this repository.
3. Place the project folder inside `C:\wamp64\www\`.
4. Open phpMyAdmin.
5. Create a database named `biniyam_portfolio`.
6. Create the required `messages` and `admins` tables.
7. Configure the database connection in `config/database.php`.
8. Create an administrator account.
9. Open the website:

   `http://localhost/Personal_Portfolio/`

## Admin Dashboard

Admin Login URL:

`http://localhost/Personal_Portfolio/admin/login.php`

**Admin Login Credentials (Local Development)**

- Email: `admin@gmain.com`
- Password: `admin123`

The administrator can:
- View received contact messages.
- View complete message details.
- Delete unwanted messages.
- Log out securely.

## Author

**Biniyam Desalegn**

Software Engineering Student | Front-End Developer | Aspiring Full-Stack Developer

- Email: biniyamd746@gmail.com
- GitHub: [biniyam847](https://github.com/biniyam847)

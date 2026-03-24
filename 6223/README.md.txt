# Personal Finance Dashboard

## Project Description
A simple web-based personal finance dashboard built with PHP, MySQL, HTML, CSS, and JavaScript.  
Features include:
- User authentication (register/login/logout)
- Add, view, and filter transactions
- Income, expenses, and balance summary
- Doughnut chart for financial overview
- Sidebar navigation and responsive layout

## Folder Structure

project/
│── auth/
│ ├── register.php
│ ├── login.php
│ └── logout.php
│── includes/
│ ├── db.php
│── add_transaction.php
│── contact.php
│── fetch_transactions.php
│── finance_db.sql
│── index.php
│── README.md
│── reports.php
│── script.js
│── style.css
│── transactions.php


## Setup Instructions
1. Install **XAMPP** or **WAMP** on your machine.
2. Place the project folder inside the `htdocs` (XAMPP) or `www` (WAMP) directory.
3. Start **Apache** and **MySQL** services.
4. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database, and import `database.sql`.
5. Open `http://localhost/project/` in your browser.
6. Register a new user or login with existing credentials to access the dashboard.

## Features
- Add income and expense transactions
- View transaction history with search/filter
- Real-time doughnut chart showing Income, Expenses, and Savings
- Responsive sidebar with user info and quick actions
- User authentication with session management

## Author
6223 | D.N.Wanigasinghe | ASP/2023/004 


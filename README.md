# 🍽️ Restaurant Reservation System

A simple web-based restaurant reservation system built with PHP and MySQL. Allows users to make table reservations and view the reservations list.
---

## Features

- Make a table reservation (name, date, time, number of guests)
- View all reservations list
- MySQL database backend
- Simple, clean UI with CSS styling

---

## Tech Stack

- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL (via MySQLi)
- **Local server:** XAMPP (Apache + MySQL)

---

## Running Locally

1. Install [XAMPP](https://www.apachefriends.org)
2. Copy the project folder to `C:\xampp\htdocs\Purojecto`
3. Start **Apache** and **MySQL** in XAMPP Control Panel
4. Open **phpMyAdmin** at `http://localhost/phpmyadmin` and create a database named `restauracja`
5. Import the database schema
6. Open the app at `http://localhost/Purojecto/index.php`

---

## Project Structure

```
Purojecto/
├── index.php              # Home page
├── rezerwacja.php         # Reservation form
├── lista_rezerwacji.php   # Reservations list
├── db.php                 # Database connection
├── style.css              # Styling
└── assets/                # Static assets
```

<?php
// Dane logowania do bazy danych
$host = "localhost";
$user = "root";
$password = ""; // domyślnie puste dla XAMPP
$dbname = "restauracja"; // nazwa Twojej bazy danych

// Tworzenie połączenia
$mysqli = new mysqli($host, $user, $password, $dbname);

// Sprawdzenie błędu połączenia
if ($mysqli->connect_error) {
    die("Błąd połączenia z bazą danych: " . $mysqli->connect_error);
}

// Ustawienie kodowania znaków (ważne dla polskich znaków)
$mysqli->set_charset("utf8mb4");
?>

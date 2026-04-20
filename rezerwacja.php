<?php
require_once("db.php");

// Obsługa formularza
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Dane klienta
    $imie = $_POST["imie"];
    $nazwisko = $_POST["nazwisko"];
    $telefon = $_POST["telefon"];

    // Dane rezerwacji
    $data = $_POST["data"];
    $godzina = $_POST["godzina"];
    $liczba_osob = $_POST["liczba_osob"];
    $id_stolika = $_POST["id_stolika"];
    $id_kelnera = $_POST["id_kelnera"];

    // Dodaj klienta
    $stmt = $mysqli->prepare("INSERT INTO klienci (imie, nazwisko, telefon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $imie, $nazwisko, $telefon);
    $stmt->execute();
    $id_klienta = $stmt->insert_id;
    $stmt->close();

    // Dodaj rezerwację
    $stmt = $mysqli->prepare("INSERT INTO rezerwacje (id_klienta, data, godzina, liczba_osob, id_stolika, id_kelnera, status)
                              VALUES (?, ?, ?, ?, ?, ?, 'oczekująca')");
    $stmt->bind_param("issiii", $id_klienta, $data, $godzina, $liczba_osob, $id_stolika, $id_kelnera);
    $stmt->execute();
    $stmt->close();

    echo "<p>✅ Rezerwacja została zapisana. Dziękujemy!</p>";
}
?>

<!-- Formularz rezerwacji -->
<h2>Zarezerwuj stolik</h2>
<form method="post">
    <label>Imię:</label><br>
    <input type="text" name="imie" required><br><br>

    <label>Nazwisko:</label><br>
    <input type="text" name="nazwisko" required><br><br>

    <label>Telefon:</label><br>
    <input type="text" name="telefon" required><br><br>

    <label>Data:</label><br>
    <input type="date" name="data" required><br><br>

    <label>Godzina:</label><br>
    <input type="time" name="godzina" required><br><br>

    <label>Liczba osób:</label><br>
    <input type="number" name="liczba_osob" min="1" required><br><br>

    <label>Stolik (ID):</label><br>
    <input type="number" name="id_stolika" min="1" required><br><br>

    <label>Kelner:</label><br>
    <select name="id_kelnera" required>
        <option value="">-- Wybierz kelnera --</option>
        <?php
        // Pobierz kelnerów z bazy
        $kelnerzy = $mysqli->query("SELECT id_pracownika, imie, nazwisko FROM pracownicy WHERE stanowisko = 'kelner'");
        while ($k = $kelnerzy->fetch_assoc()) {
            echo "<option value='{$k['id_pracownika']}'>{$k['imie']} {$k['nazwisko']}</option>";
        }
        ?>
    </select><br><br>

    <input type="submit" value="Zarezerwuj">
</form>

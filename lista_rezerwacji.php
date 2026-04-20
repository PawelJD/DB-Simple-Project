<?php
require_once("db.php");

// Pobranie rezerwacji wraz z danymi klienta, stolika i kelnera
$rez = $mysqli->query("
    SELECT 
        r.id_rezerwacji,
        r.data,
        r.godzina,
        r.liczba_osob,
        r.status,
        s.numer_stolika,
        k.imie AS imie_klienta,
        k.nazwisko AS nazwisko_klienta,
        p.imie AS imie_kelnera,
        p.nazwisko AS nazwisko_kelnera
    FROM rezerwacje r
    JOIN klienci k ON r.id_klienta = k.id_klienta
    JOIN stoliki s ON r.id_stolika = s.id_stolika
    JOIN pracownicy p ON r.id_kelnera = p.id_pracownika
    ORDER BY r.data, r.godzina;
");

echo "<h2>Lista rezerwacji</h2>";

if ($rez->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>ID</th>
                <th>Data</th>
                <th>Godzina</th>
                <th>Klient</th>
                <th>Stolik</th>
                <th>Liczba osób</th>
                <th>Kelner</th>
                <th>Status</th>
            </tr>";
    while ($r = $rez->fetch_assoc()) {
        echo "<tr>
                <td>{$r['id_rezerwacji']}</td>
                <td>{$r['data']}</td>
                <td>{$r['godzina']}</td>
                <td>{$r['imie_klienta']} {$r['nazwisko_klienta']}</td>
                <td>{$r['numer_stolika']}</td>
                <td>{$r['liczba_osob']}</td>
                <td>{$r['imie_kelnera']} {$r['nazwisko_kelnera']}</td>
                <td>{$r['status']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>Brak rezerwacji.</p>";
}
?>

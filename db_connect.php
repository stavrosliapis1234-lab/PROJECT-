<?php
$servername = "localhost";
$username = "root"; // Το προεπιλεγμένο username στο XAMPP
$password = "";     // Προεπιλογή δεν έχει κωδικό
$dbname = "inventory_db";

// Δημιουργία σύνδεσης
$conn = new mysqli($servername, $username, $password, $dbname);

// Έλεγχος σύνδεσης
if ($conn->connect_error) {
    die("Αποτυχία σύνδεσης: " . $conn->connect_error);
}
?>
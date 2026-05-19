<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Προβολή Αποθέματος</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Τρέχον Απόθεμα Αποθήκης</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Όνομα</th>
                <th>Ποσότητα</th>
                <th>Τιμή (€)</th>
            </tr>
            
            <?php
            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                    echo "<td>" . $row["quantity"] . "</td>";
                    echo "<td>" . $row["price"] . " €</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align: center;'>Η αποθήκη είναι άδεια.</td></tr>";
            }
            $conn->close();
            ?>
        </table>
        <br>
        <div style="text-align: center;">
            <a href="index.php" class="btn">Επιστροφή στο Μενού</a>
        </div>
    </div>
</body>
</html>
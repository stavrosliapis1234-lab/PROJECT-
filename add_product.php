<?php
include 'db_connect.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $sql = "INSERT INTO products (name, quantity, price) VALUES ('$name', '$quantity', '$price')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='success-msg'>Το προϊόν προστέθηκε επιτυχώς!</div>";
    } else {
        $message = "Σφάλμα: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Προσθήκη Προϊόντος</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Εισαγωγή Νέου Προϊόντος</h2>
        
        <?php echo $message; ?>

        <form method="post" action="add_product.php">
            <label>Όνομα Προϊόντος:</label>
            <input type="text" name="name" required>
            
            <label>Ποσότητα (Τεμάχια):</label>
            <input type="number" name="quantity" required>
            
            <label>Τιμή (€):</label>
            <input type="number" step="0.01" name="price" required>
            
            <input type="submit" value="Αποθήκευση">
        </form>
        <br>
        <div style="text-align: center;">
            <a href="index.php" class="btn">Επιστροφή στο Μενού</a>
        </div>
    </div>
</body>
</html>
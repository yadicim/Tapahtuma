<?php
session_start();
require_once('config.php');

// Connect to MySQL
$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if (!$link) {
    die('Failed to connect to server: ' . mysqli_connect_error());
}

// Get form data
$email = $_POST['email'] ?? '';

// Basic validation
if (empty($email)) {
    die("Kirjoita sähköpostiosoite.");
}

// Prepared statement
$stmt = mysqli_prepare(
    $link,
    "INSERT INTO Subscriber (email) VALUES (?)"
);

mysqli_stmt_bind_param($stmt, "s", $email);

if (mysqli_stmt_execute($stmt)) {
    echo "
        <script>
            alert('Kiitos! Sähköpostiosoite on talennettu');
            window.location.href = 'index.php';
        </script>
    ";
} else {
    echo "Virhe: " . mysqli_error($link);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>

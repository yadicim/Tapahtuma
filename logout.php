<?php
// Start session
session_start();

// Unset all session variables
unset($_SESSION['SESS_MEMBER_ID']);
unset($_SESSION['SESS_LOGIN_NAME']);
unset($_SESSION['SESS_FIRST_NAME']);
unset($_SESSION['SESS_LAST_NAME']);

// Destroy the session
session_destroy();
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirjauduttu ulos - Maailman Tapahtuma</title>

    <?php include 'includes.php'; ?>
    <?php include_css(); ?> <!-- CSS -->
</head>
<body class="logout-page d-flex flex-column min-vh-100">

    <?php include 'navbar.php'; ?>

    <div class="logout-container">
        <div class="logout-card">
            <h3><i class="fa fa-sign-out-alt"></i> Olet kirjautunut ulos</h3>
            <p class="text-center mt-3">Istuntosi on päättynyt onnistuneesti.</p>
            <p class="text-center mt-2">Palaa <a href="login-form.php">kirjautumissivulle</a> kirjautuaksesi uudelleen.</p>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <?php include_js(); ?> <!-- JS -->

</body>
</html>

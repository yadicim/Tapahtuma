<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luo tili - Maailman Tapahtuma</title>

    
    <title>Maailman Tapahtuma</title>
    <?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->
</head>
<body class="register-page">

    <?php include 'navbar.php'; ?>

    <div class="register-card">
        <h3>Luo uusi tili</h3>

        <?php
        if (isset($_SESSION['ERRMSG_ARR']) && is_array($_SESSION['ERRMSG_ARR']) && count($_SESSION['ERRMSG_ARR']) > 0) {
            echo '<div class="error-msg"><ul>';
            foreach ($_SESSION['ERRMSG_ARR'] as $msg) {
                echo '<li>' . htmlspecialchars($msg) . '</li>';
            }
            echo '</ul></div>';
            unset($_SESSION['ERRMSG_ARR']);
        }
        ?>

        <form id="registerForm" method="post" action="register-exec.php">
            <div class="form-group">
                <label for="fname">Etunimi</label>
                <input type="text" name="fname" id="fname" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="lname">Sukunimi</label>
                <input type="text" name="lname" id="lname" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Sähköposti</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="login">Käyttäjänimi</label>
                <input type="text" name="login" id="login" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password">Salasana</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="cpassword">Vahvista salasana</label>
                <input type="password" name="cpassword" id="cpassword" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Luo tili</button>

            <div class="link">
                <p>Onko sinulla jo tili? <a href="login-form.php">Kirjaudu sisään</a></p>
            </div>
        </form>
    </div>

    <?php include 'footer.php'; ?>

    <?php include_js(); ?> <!-- JS  -->
</body>
</html>

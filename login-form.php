<?php
session_start();
if (isset($_SESSION['SESS_MEMBER_ID']) && trim($_SESSION['SESS_MEMBER_ID']) != '') {
    if ($_SESSION['SESS_LOGIN_NAME'] == 'admin') {
        header("Location:admin.php");
    } else {
        header("Location: member-index.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirjaudu sisään - Maailman Tapahtuma</title>

    <?php include 'includes.php'; ?>
    <?php include_css(); ?> <!-- CSS -->
</head>
<body class="login-page d-flex flex-column min-vh-100">

    <?php include 'navbar.php'; ?>
  <div class="login-container">
    <div class="login-card">
        <h3><i class="fa fa-sign-in-alt"></i> Kirjaudu sisään</h3>

        <form id="loginForm" name="loginForm" method="post" action="login-exec.php">
            <div class="form-group">
                <label for="login">Käyttäjänimi</label>
                <input name="login" type="text" class="form-control" id="login" required>
            </div>

            <div class="form-group">
                <label for="password">Salasana</label>
                <input name="password" type="password" class="form-control" id="password" required>
            </div>

            <button type="submit" name="Submit" class="btn btn-primary mt-2">Kirjaudu</button>

            <div class="link">
                <p>Et ole vielä käyttäjä? <a href="register-form.php">Luo tili</a></p>
                <p>Unohditko salasanasi? <a href="new-password.php">Nollaa salasana</a></p>
            </div>
        </form>
      </div>
    </div>

    <?php include 'footer.php'; ?>
    <?php include_js(); ?> <!-- JS -->

</body>
</html>

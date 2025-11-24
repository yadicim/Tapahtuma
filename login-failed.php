<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php include 'includes.php';?>
 <?php include_css(); ?> <!-- CSS -->

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Failed</title>
<link href="loginmodule.css" rel="stylesheet" type="text/css" />
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="login-failed-container">
    <h1>Kirjautuminen Epäonnistui</h1>
    <h4 class="err"> Tarkista käyttäjätunnuksesi ja salasanasi</h4>

    <div class="button-container">
        <div class="btn-box">
            <p>Onko sinulla tili?</p>
            <a href="login-form.php" class="btn">Kirjaudu sisään</a>
        </div>
        <div class="btn-box">
            <p>Ei vielä käyttäjä?</p>
            <a href="register-form.php" class="btn">Luo tili</a>
        </div>
        <div class="btn-box">
            <p>Salasana unohtunut?</p>
            <a href="new-password.php" class="btn">Uusi salasana</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>



<?php include_js(); ?> <!-- JS  -->

</body>
</html>

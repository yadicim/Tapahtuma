<?php
require 'config.php';  // DB connection
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Email check
    if (!isset($_POST["email"]) || empty(trim($_POST["email"]))) {
        $message = "Kirjoita email.";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Kirjoita sähköpostiosoite.";
        } else {
            // Token 
            try {
                $token = bin2hex(random_bytes(4));  // 8 hex token
            } catch (Exception $e) {
                $message = "Token error.";
            }

            if (empty($message)) {
                $token_hash = md5($token);
                $expiry = date("Y-m-d H:i:s", time() + 60 * 30);  // 30 m

                // DB 
                $sql = "UPDATE tapahtuma SET passwd = ?, reset_token_expires_at = ? WHERE email = ?";
                $stmt = $conn->prepare($sql);
                if (!$stmt) {
                    $message = "Database error.";
                } else {
                    $stmt->bind_param("sss", $token_hash, $expiry, $email);
                    $stmt->execute();
                    if ($stmt->affected_rows === 0) {
                        $message = "Email ei löytynyt.";
                    } else {
                        // PHPMailer mail sending
                        $mail = new PHPMailer(true);
                        try {
                            $mail->isSMTP();
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'yadigar.benli@gmail.com';
                            $mail->Password = 'irnhfbfqbemcuqca';
                            $mail->SMTPSecure = 'tls';
                            $mail->Port = 587;

                            $mail->setFrom('yadigar.benli@gmail.com', 'YourApp');  
                            $mail->addAddress($email);                      

                            $mail->isHTML(false);
                            $mail->Subject = 'Uusi salasana';
                            $mail->Body    = "Hei,\n\nMaailman tapahtuma netti sivun uusi salasanasi on: $token\n\nKirjaudu sisään ja vaihda salasana heti.\nYstävällisin terveisin \nMaailman tapahtuma tiimi";

                            $mail->send();
                            $message = "Sähköposti lähetetty osoitteeseen " . htmlspecialchars($email);
                        } catch (Exception $e) {
                            $message = "Mail could not send: {$mail->ErrorInfo}";
                        }
                    }
                    $stmt->close();
                }
            }
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salasana Reset</title>
   <?php include 'includes.php'; ?>
   <?php include_css(); ?>

   </head>
<body>
<?php include 'navbar.php'; ?>

<div class="outer-frame-pass">
    <h2>Uusi salasana</h2>
    <p>Kirjoita sähköpostiosoitteesi saadaksesi uuden salasanan:</p>
    <?php if (!empty($message)) : ?>
        <div class="message"><?php echo $message; ?></div>
        <?php if (strpos($message, 'lähetetty') !== false) : ?>
            <div class="link">
                <p align="center">Log in <br> 
                <a href="login-form.php">Click here</a></p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    <form action="" method="POST">
        <input type="email" name="email" placeholder="Sähköposti" required>
        <br>
        <input type="submit" value="Lähetä">
    </form>
</div>
<?php include 'footer.php'; ?>
<?php include_js(); ?>

</body>
</html>

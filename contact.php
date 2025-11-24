<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yhteystiedot</title>

    <?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include 'navbar.php'; ?>

    <!-- Content -->
<div class="outer-frame">
    <div class="contact-container">
        <div class="container-fluid flex-grow-1 flex-shrink-0">
            <div class="px-lg-5">
                <div class="row py-5">
                    <div class="contact-info">
                        <div class="col-lg-12 mx-auto text-center">

                            <h1 class="display-4">Unohtumaton Tapahtuma</h1>
                            <p class="lead mb-3">
                                Autamme sinua suunnittelemaan ja toteuttamaan kaikenlaisia tapahtumia –
                                yritystilaisuuksista yksityisiin juhliin. Ota yhteyttä ja tehdään 
                                yhdessä täydellinen tapahtuma tai ota infoa meidän tapahtumasta.
                            </p>

                            <p class="text-muted">
                                Täytä alla oleva lomake, niin palaamme sinulle mahdollisimman pian.
                            </p>
                        </div>

                        <!-- Contact Form -->
                        <div class="contact-form">
                            <form action="send.php" method="POST" class="mt-4" style="max-width: 600px; margin: 0 auto;">
                                <div class="form-group mb-3">
                                    <label for="name">Etunimi ja Sukunimi</label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="email">Sähköposti</label>
                                    <input type="email" id="email" name="email" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="tel">Puhelin</label>
                                    <input type="tel" id="tel" name="tel" class="form-control" placeholder="123-456-7890" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="eventType">Tapahtuman tyyppi</label>
                                    <input type="text" id="eventType" name="eventType" class="form-control" placeholder="Esim. yritystapahtuma, syntymäpäivä, konferenssi">
                                </div>

                                <div class="form-group mb-4">
                                    <label for="message">Viesti</label>
                                    <textarea id="message" name="message" class="form-control" rows="4" required></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    Lähetä
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <?php include 'footer.php'; ?>
    <?php include_js(); ?> <!-- JS -->

</body>
</html>

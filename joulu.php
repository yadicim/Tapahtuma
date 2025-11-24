<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joulu ilmoitus</title>

    <?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include 'navbar.php'; ?>

    <!-- Content -->
<div class="joulu-outer-frame">
    <div class="contact-container">
        <div class="container py-5"> 
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-sm-10"> 
                    <div class="joulu-form">
                        <h1 class="display-4 text-center">Joulu Juhla Ilmoitus</h1>
                        <form action="joulu-send.php" method="POST" class="mt-4">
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
                                <label for="hloomaara">Henkilöiden määrä:</label>
                                <input type="number" id="hloomaara" name="hloomaara" min="1" placeholder="Montako henkilöä" class="form-control">
                            </div>

                            <div class="form-group mb-4">
                                <label for="message">Viesti</label>
                                <textarea id="message" name="message" class="form-control" rows="4" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 mt-3">
                                Lähetä
                            </button>
                        </form>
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

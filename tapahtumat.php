<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joulu Party</title>

    <?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include 'navbar.php'; ?>

    <!-- Hero Section -->
    <div class="w-100 my-md-3 pl-md-3">
      <div class="bg-light mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden">
        <div class="my-3 p-3">
          <h1 class="display-5">Tervetuloa Joulu Partyyn!</h1>
          <p class="lead">Koetaan ja juhlitaan joulun henki yhdessä hauskan ohjelman ja hyvän ruoan parissa.</p>
        </div>
        <a href="tapahtumat.php" style="text-decoration: none;">
          <div class="bg-dark box-shadow mx-auto" style="width: 80%; height: 400px; border-radius: 21px 21px 0 0; background-image: url('css/img/christmas-2.jpg'); background-size: cover; background-position: center;"></div>
        </a>
      </div>

      <!-- Event Info Section -->
      <div class="bg-light mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden mt-4">
        <h2 class="display-6">Tapahtumatiedot</h2>
        <p><strong>Paikka:</strong> OSAO</p>
        <p><strong>Aika:</strong> 17.12.2025 klo 17:00 – 00:30</p>

        <h3 class="mt-4">Ohjelma</h3>
        <ul class="list-unstyled">
          <li>🎵 Elävää musiikkia ja DJ – tanssilattia kuumana koko illan</li>          
          <li>🎯 Fun-alue: bingo, karaokea, mini-golf ja stailauspiste</li>
          <li>🍴 Street food & juomat (ostettavissa erikseen)</li>
        </ul>

        <h3 class="mt-4">Liput</h3>
        <p>Party-lippu sisältää pääsyn bileisiin, huveihin ja ohjelma-alueille.<br>
        Hinta: <strong>52,90 €</strong></p>

        <p class="mt-4"><em>Tapahtuma on K‑18, alueella anniskelu. Turvallisuuden vuoksi turvatarkastus sisään tullessa.</em></p>
	    <a href="joulu.php" class="tapahtumat-btn">Klikka ja Sukella Hauskaan</a>
      </div>
    </div>

    <?php include 'footer.php'; ?>
    <?php include_js(); ?> <!-- JS -->

</body>
</html>

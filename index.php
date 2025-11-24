<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maailman Tapahtuma</title>

    <?php include 'includes.php';?>
    <?php include_css(); ?> <!-- CSS -->
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include 'navbar.php'; ?>


<div class="joulu">
   <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
      <div class="col-md-5 p-lg-5 mx-auto my-5">
        <h1 class="display-4 font-weight-normal">Tule Juhlimaan Joulua!</h1>
        <p class="lead font-weight-normal">Liity mukaan ja tee tästä joulusta ikimuistoinen!</p>
        <a class="btn btn-outline-secondary" href="tapahtumat.php">Tutustu ohjelmaan</a>
      </div>
	  <div class="product-device shadow-sm d-none d-md-block" 
       style="background-image: url('css/img/1.png'); background-size: cover; background-position: center;"></div>
  
  <div class="product-device product-device-2 shadow-sm d-none d-md-block" 
       style="background-image: url('css/img/4.jpg'); background-size: cover; background-position: center;"></div>
</div>
</div>
<div class="boxes">
    <div class="d-md-flex flex-md-equal w-100 my-md-3 pl-md-3">
      <div class="bg-dark mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center text-white overflow-hidden">
        <div class="my-3 py-3">
          <h2 class="display-5">Suunitellaan Syntymäpäiväsi Yhdessä!</h2>
          <h4 class="lead">Kysy meiltä mitä haluat; kakku, koriste, juoma jne...</h4>
        </div>
	<a href="contact.php" style="text-decoration: none;">
        <div class="hover-image bg-light box-shadow mx-auto" style="width: 80%; height: 300px; border-radius: 21px 21px 0 0;  background-image: url('css/img/birthday.png');
            background-size: cover;
            background-position: center;"></div>
	</a>
        </div>
	

	 <div class="bg-light mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden">
          <div class="my-3 p-3">
           <h2 class="display-5">Juhlitaan Halloween Yhdessä</h2>
           <h4 class="lead">Juhlitaan halloweenia mahdollisimman aavemaisella tavalla :)</h4>
        </div>
	<a href="contact.php" style="text-decoration: none;">
        <div class="hover-image bg-dark box-shadow mx-auto" style="width: 80%; height: 300px; border-radius: 21px 21px 0 0;  background-image: url('css/img/halloween.png');
            background-size: cover;
            background-position: center;"></div>
	</a>
	</div>
    </div>

    <div class="d-md-flex flex-md-equal w-100 my-md-3 pl-md-3">
      <div class="bg-light mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden">
        <div class="my-3 p-3">
          <h2 class="display-5">Tunneaan Joulun Henki Yhdessä</h2>
          <h4 class="lead">Koetaan, juhlitaan joulun henki yhdessä</h4>
        </div>
        <a href="tapahtumat.php" style="text-decoration: none;">
        <div class="hover-image bg-dark box-shadow mx-auto" style="width: 80%; height: 300px; border-radius: 21px 21px 0 0;  background-image: url('css/img/christmas.png');
            background-size: cover;
            background-position: center ;"></div>
	</a>

      </div>
      <div class="bg-dark mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center text-white overflow-hidden">
        <div class="my-3 py-3">
          <h2 class="display-5">Pidetään Hauskaa Pääsiäisenä Yhdessä</h2>
          <h4 class="lead">Oletteko valmiita etsimään munat yhdessä?</h4>
        </div>
        <a href="contact.php" style="text-decoration: none;">
        <div class="hover-image bg-dark box-shadow mx-auto" style="width: 80%; height: 300px; border-radius: 21px 21px 0 0;  background-image: url('css/img/easter2.png');
            background-size: cover;
            background-position: center 0.05px;"></div>
	</a>
	</div>
    </div>

    <?php include 'footer.php'; ?>

    <?php include_js(); ?> <!-- JS  -->

</body>
</html>

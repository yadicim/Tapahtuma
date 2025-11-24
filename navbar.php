<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Navbar menü 
$menu = [
    "Etusivu" => "index.php",
    "Tapahtumat" => "tapahtumat.php",
    "Yhteystiedot" => "contact.php",
    "Tulee Mukaan" => [
        "Rekisteröinti" => "register-form.php",
        "Kirjaudu Sisään" => "login-form.php"
    ]
];
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-light " >
    <a class="navbar-brand" href="index.php">Maailman Tapahtuma</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" 
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav">
            <?php foreach($menu as $title => $link): ?>
                <?php if(is_array($link)): ?>
                    <?php $dropdownId = "navbarDropdown".preg_replace('/\s+/', '', $title); ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php 
                            foreach($link as $subLink) {
                                if(basename($subLink) == $current_page) echo 'active';
                            }
                        ?>" href="#" id="<?php echo $dropdownId; ?>" role="button" 
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?php echo $title; ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="<?php echo $dropdownId; ?>">
                            <?php foreach($link as $subTitle => $subLink): ?>
                                <a class="dropdown-item <?php echo (basename($subLink) == $current_page) ? 'active' : ''; ?>" href="<?php echo $subLink; ?>">
                                    <?php echo $subTitle; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item <?php echo ($link == $current_page) ? 'active' : ''; ?>">
                        <a class="nav-link" href="<?php echo $link; ?>"><?php echo $title; ?></a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

	<ul class="navbar-nav ml-auto">

            <?php if(isset($_SESSION['SESS_LOGIN_NAME'])): ?>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userMenu"
                       role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php echo htmlspecialchars($_SESSION['SESS_LOGIN_NAME']); ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">

                        <!-- Admin menu -->
                        <?php if (!empty($_SESSION['SESS_IS_ADMIN']) && $_SESSION['SESS_IS_ADMIN'] == 1): ?>
                            <a class="dropdown-item" href="admin-index.php">Admin Panel</a>
                            <a class="dropdown-item" href="admin-panel.php">Admin Hallinta Panel</a>
                            <a class="dropdown-item" href="admin-joulu.php">Tapahtuma Liittyvät</a>
                            <div class="dropdown-divider"></div>
                        <?php endif; ?>

                        <!--Member menu -->
                        <a class="dropdown-item" href="member-index.php">Profiili</a>
                        <a class="dropdown-item" href="logout.php">Kirjaudu ulos</a>
                    </div>
                </li>

            <?php else: ?>

                <li class="nav-item">
                    <a class="nav-link" href="login-form.php">Kirjaudu</a>
                </li>

            <?php endif; ?>

        </ul>    </div>
</nav>
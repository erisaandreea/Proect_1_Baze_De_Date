<?php
session_start();

// Verificăm dacă utilizatorul este logat, altfel redirecționăm pe pagina principală
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE HTML>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmare Delogare</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
</head>
<body class="is-preload">

<section id="sidebar">
    <div class="inner">
        <nav>
            <ul>
                <li><a href="index.php">Start</a></li>
                <li><a href="who.php">Galerie</a></li>
                <li><a href="what.php">Scop</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Dacă utilizatorul este logat -->
                    <li><a href="contact.php">Contact</a></li>

					<!-- Verificăm dacă utilizatorul este admin -->
                    <?php if ($_SESSION['rol'] == 'admin'): ?>
                        <li><a href="admin.php">Panou Admin</a></li> <!-- Panoul Admin -->
                    <?php endif; ?>
                    
                    <li><a href="logout_confirm.php">Delogare</a></li>
                    
                <?php else: ?>
                    <!-- Dacă nu este logat, trimite-l pe get.php pentru înregistrare/login -->
                    <li><a href="get.php">Înregistrare / Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</section>  

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Confirmare Delogare -->
        <section id="confirmation" class="wrapper style1 fullscreen fade-up">
            <div class="inner">
                <h2>Sigur vrei să te deloghezi?</h2>
                <p>Vei fi redirecționat pe pagina principală după ce te deconectezi.</p>
                <form action="logout.php" method="POST">
                    <button type="submit" name="confirm_logout" class="button">Da, deloghează-mă</button>
                </form>
                <a href="index.php" class="button">Nu, anulează</a>
            </div>
        </section>

    </div>

    <!-- Footer -->
    <footer id="footer" class="wrapper style1-alt">
        <div class="inner">
            <ul class="menu">
                <li>&copy; Untitled. All rights reserved.</li>
                <li>Design: <a href="https://www.instagram.com/cioco_art/" target="_blank">Erisa-Andreea</a></li>
                <li><a href="https://www.facebook.com/erisaandreea.cumparatu" class="fa fa-facebook" target="_blank"></a></li>
                <li><a href="https://www.instagram.com/erisaandreea/" class="fa fa-instagram" target="_blank"></a></li>
                <li><a href="https://www.facebook.com/sharer/" class="fa fa-thumbs-up" target="_blank"></a></li>
                <li><a href="https://www.facebook.com/sharer/" class="fa fa-share-alt" target="_blank"></a></li>
            </ul>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/jquery.scrollex.min.js"></script>
    <script src="assets/js/jquery.scrolly.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>

</body>
</html>

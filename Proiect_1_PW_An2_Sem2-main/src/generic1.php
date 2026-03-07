<?php
session_start();
include('connect1.php');

// Autentificare cu cookie remember_token
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];

   $stmt = $con->prepare("SELECT * FROM utilizatori WHERE remember_token = :token");
$stmt->execute([':token' => $token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['nume'] = $user['nume'];
    $_SESSION['rol'] = $user['rol'];
}

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nume'] = $user['nume'];
    }
}

// Redirecționare dacă nu este logat
if (!isset($_SESSION['user_id'])) {
    header("Location: get.php");
    exit();
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Donații</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="is-preload">

<section id="donations-sidebar">
    <div class="inner">
        <h2>Opțiuni de donație</h2>
        <p>Sprijină proiectele noastre prin donații. Alege o sumă și completează datele!</p>

        <form method="post" action="procesare_donation.php">
            <div class="donation-options">
                <label for="donatie">Alege suma dorită:</label>
                <select id="donatie" name="donatie" required>
                    <option value="50">50 RON</option>
                    <option value="100">100 RON</option>
                    <option value="200">200 RON</option>
                    <option value="500">500 RON</option>
                    <option value="1000">1000 RON</option>
                    <option value="1500">1500 RON</option>
                    <option value="2000">2000 RON</option>
                </select>
            </div>

            <div class="payment-details">
                <label for="name">Nume complet:</label>
                <input type="text" id="name" name="name" autocomplete="new-name" required />

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" autocomplete="new-email" required />

                <label for="payment_method">Metodă de plată:</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="card">Card bancar</option>
                    <option value="paypal">PayPal</option>
                </select>

            </div>

            <ul class="actions">
                <li><input type="submit" value="Donează acum" class="button submit"></li>
            </ul>
        </form>
    </div>
</section>

	<!-- Wrapper -->
    <div id="wrapper">
			
			<!-- Three -->
			<section id="three" class="wrapper style1 fade-up">
				<div class="inner">
					<h2>Erisa-Andreea</h2>
					<p></p>

						<section>

                        <section>
                        <?php
// Presupunem că ai deja conectarea la baza de date făcută cu include('connect1.php');
$stmt = $con->prepare("SELECT * FROM imagini WHERE id = :id");
$stmt->execute([':id' => 1]);
$imagini = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
		<section id="one" class="wrapper style2 spotlights">
    <?php    foreach ($imagini as $imagine) {  ?>
        <section>
		<img src="uploads/gallery/<?php echo $imagine['imagine']; ?>" alt="<?php echo htmlspecialchars($imagine['titlu']); ?>" style="max-width: 50%; height: auto; display: block; margin: 0 auto;" />

            <div class="content">
                <div class="inner">
                    <h2><?php echo htmlspecialchars($imagine['titlu']); ?></h2>
                </div>
            </div>
        </section>
    <?php } ?>
</section>

						</section>

                        <section>

                        <?php
// Presupunem că ai deja conectarea la baza de date făcută cu include('connect1.php');
$stmt = $con->prepare("SELECT * FROM imagini WHERE id = :id");
$stmt->execute([':id' => 1]);
$imagine = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<section id="one" class="wrapper style2 spotlights">
    <?php    foreach ($imagini as $imagine) {  ?>
        <section>
                        <div class="content">
                <div class="inner">
                <p><?php echo htmlspecialchars($imagine['descriere']); ?></p>
                </div>
            </div>
        </section>
    <?php } ?>
</section>
                        </section>
					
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

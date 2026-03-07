<?php
session_start();
include('connect1.php');

$uploadSuccess = false;
$uploadErrors = [];

// Verificăm auto-login dacă sesiunea nu există, dar avem tokenul în cookie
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
}

// Verificăm dacă utilizatorul a încărcat deja un fișier
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
   $stmt = $con->prepare("SELECT artwork_filename FROM utilizatori WHERE id = :id");
$stmt->execute([':id' => $userId]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

    // Dacă fișierul există deja, oprim procesul de încărcare
    if (!empty($userData['artwork_filename'])) {
        $fileAlreadyUploaded = true;
    } else {
        $fileAlreadyUploaded = false;
    }
}

// 🔽 Procesul de upload al fișierului
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['artwork']) && !$fileAlreadyUploaded) {
    $targetDir = "uploads/artwork/";
    $fileName = basename($_FILES["artwork"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    $allowedTypes = ['jpg', 'jpeg', 'png'];
    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["artwork"]["tmp_name"], $targetFilePath)) {
            $stmt = $con->prepare("UPDATE utilizatori SET artwork_filename = :file WHERE id = :id");
if ($stmt->execute([
    ':file' => $fileName,
    ':id' => $userId
])) { 
                $uploadSuccess = true;
                $userData['artwork_filename'] = $fileName; // actualizam $userData pentru a afișa fișierul

                // După încărcare cu succes, redirecționează către who1.php
                header("Location: who1.php");
                exit; // Asigură-te că execuția se oprește aici
            } else {
                $uploadErrors[] = "Eroare la salvarea în baza de date.";
            }
        } else {
            $uploadErrors[] = "Fișierul nu a putut fi încărcat pe server.";
        }
    } else {
        $uploadErrors[] = "Tipul fișierului nu este permis. Doar JPG, JPEG, PNG.";
    }
}

// Procesare căutare
$searchQuery = '';
$imagini = []; // IMPORTANT - o definim din start

try {

    if (isset($_GET['search']) && !empty($_GET['search'])) {

        $searchQuery = $_GET['search'];
        $stmt = $con->prepare("SELECT * FROM imagini WHERE titlu LIKE :search ORDER BY id ASC");
        $stmt->execute([
            ':search' => "%$searchQuery%"
        ]);

    } else {

        $stmt = $con->prepare("SELECT * FROM imagini ORDER BY id ASC");
        $stmt->execute();
    }

    $imagini = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $imagini = [];
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Hyperspace by HTML5 UP</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>

    <script>
        function handleLearnMoreClick() {
            <?php if (isset($_SESSION['user_id'])): ?>
                window.location.href = "generic.html";
            <?php else: ?>
                window.location.href = "get.php";
            <?php endif; ?>
        }
    </script>
</head>
<body class="is-preload">

    <!-- Sidebar -->
    <section id="sidebar">
        <div class="inner">
            <nav>
                <ul>
                    <li><a href="index.php">Start</a></li>
                    <li><a href="who.php">Galerie</a></li>
                    <li><a href="what.php">Scop</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="contact.php">Contact</a></li>
                        <?php if ($_SESSION['rol'] == 'admin'): ?>
                            <li><a href="admin.php">Panou Admin</a></li>
                        <?php endif; ?>
                        <li><a href="logout_confirm.php">Delogare</a></li>
                    <?php else: ?>
                        <li><a href="get.php">Înregistrare / Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </section>

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Search Form -->
        <section class="wrapper style1">
            <div class="inner">
                <h1>Căutare Imagine</h1>
                <form method="get" action="">
                    <div class="field">
                        <input type="text" name="search" id="search" placeholder="Căutare după titlu" value="<?php echo htmlspecialchars($searchQuery); ?>" />
                    </div>
                    <div class="field">
                        <button type="submit" class="button">Căutare</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- One -->
		<section id="one" class="wrapper style2 spotlights">
    <?php  if (!empty($imagini)) foreach ($imagini as $imagine) {  ?>
        <section>
		<img src="uploads/gallery/<?php echo $imagine['imagine']; ?>" alt="<?php echo htmlspecialchars($imagine['titlu']); ?>" style="max-width: 30%; height: auto; display: block; margin: 0 auto;" />

            <div class="content">
                <div class="inner">
                    <h2><?php echo htmlspecialchars($imagine['titlu']); ?></h2>
                    <p><?php echo htmlspecialchars($imagine['descriere']); ?></p>
                    <ul class="actions">
                        <li><a href="<?php echo htmlspecialchars($imagine['link_pagina']); ?>" class="button">Learn more</a></li>
                    </ul>
                </div>
            </div>
        </section>
    <?php } ?>
</section>

        <!-- Arta ta -->
        <section class="wrapper style3 fade-up">
            <div class="inner">
                <h2>Dă-ne o mostră din arta ta!</h2>
                <p>Alătură-te celorlalți artiști în galeria noastră online.</p>
                <p>Încarcă un tablou al tău și noi te vom contacta pentru colaborare!</p>

                <?php if (!isset($_SESSION['user_id'])): ?>
                    <p><a href="get.php" class="button">Conectează-te pentru a încărca</a></p>
                <?php else: ?>
                    <?php if ($fileAlreadyUploaded): ?>
                        <div class="success">
                            <p>Ai încărcat deja următorul tablou:</p>
                            <img src="uploads/artwork/<?php echo $userData['artwork_filename']; ?>" alt="Tabloul încărcat" style="max-width: 40%; height: auto;">
                        </div>
                    <?php else: ?>
                        <?php if (!empty($uploadErrors)): ?>
                            <div class="error">
                                <?php foreach ($uploadErrors as $err) echo "<p>$err</p>"; ?>
                            </div>
                        <?php elseif ($uploadSuccess): ?>
                            <div class="success"><p>Tabloul a fost încărcat cu succes!</p></div>
                        <?php endif; ?>

                        <form method="post" enctype="multipart/form-data">
                            <div class="fields">
                                <div class="field">
                                    <!-- Input ascuns -->
                                    <input type="file" name="artwork" id="artwork" accept=".jpg,.jpeg,.png" required style="display: none;" onchange="showFileName()">

                                    <!-- Label care arată ca un buton -->
                                    <label for="artwork" class="button primary icon fa-upload">Alege un fișier</label>

                                    <!-- Numele fișierului ales -->
                                    <span id="file-name" style="display: block; margin-top: 0.5em;"></span>
                                </div>

                                <div class="field">
                                    <!-- Buton de trimitere -->
                                    <button type="submit" class="button">Încarcă Arta Ta!</button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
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

    <script>
        function showFileName() {
            const input = document.getElementById('artwork');
            const fileNameDisplay = document.getElementById('file-name');
            if (input.files.length > 0) {
                fileNameDisplay.textContent = "Fișier selectat: " + input.files[0].name;
            } else {
                fileNameDisplay.textContent = "";
            }
        }
    </script>

</body>
</html>

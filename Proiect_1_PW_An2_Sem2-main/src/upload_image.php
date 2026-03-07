<?php
session_start();
include('connect1.php');

// 1. Protecție: Verificăm dacă utilizatorul este autentificat și are rolul de admin
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php");
    exit();
}

$uploadSuccess = false;
$uploadErrors = [];

/* =========================
   STERGERE IMAGINE
========================= */
if (isset($_GET['delete_id'])) {
    $id_del = $_GET['delete_id'];
    
    try {
        // MODIFICARE: Folosim procedura pentru a afla numele fișierului
        $stmtImg = $con->prepare("CALL select_imagine_dupa_id(?)");
        $stmtImg->execute([$id_del]);
        $img = $stmtImg->fetch();
        $stmtImg->closeCursor(); // Eliberăm pentru următorul CALL
        
        if ($img) {
            if (file_exists('uploads/gallery/' . $img['imagine'])) {
                unlink('uploads/gallery/' . $img['imagine']);
            }
            // CALL PROCEDURA: sterge_imagine
            $stmtDel = $con->prepare("CALL sterge_imagine(?)");
            $stmtDel->execute([$id_del]);
        }
        
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    } catch (PDOException $e) {
        $uploadErrors[] = "Eroare la ștergere: " . $e->getMessage();
    }
}

/* =========================
   ADAUGARE IMAGINE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_image'])) {
    $titlu = $_POST['titlu'];
    $descriere = $_POST['descriere'];
    $link_pagina = $_POST['link_pagina'];

    if (isset($_FILES['imagine']) && $_FILES['imagine']['error'] === 0) {
        $dir = 'uploads/gallery/';
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $filename = uniqid() . '_' . basename($_FILES['imagine']['name']);
        
        if (move_uploaded_file($_FILES['imagine']['tmp_name'], $dir . $filename)) {
            try {
                // CALL PROCEDURA: adauga_imagine
                $stmt = $con->prepare("CALL adauga_imagine(?, ?, ?, ?)");
                $stmt->execute([$titlu, $descriere, $filename, $link_pagina]);
                $uploadSuccess = true;
            } catch (PDOException $e) {
                $uploadErrors[] = "Eroare DB: " . $e->getMessage();
            }
        }
    }
}

/* =========================
   EDITARE IMAGINE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_image'])) {
    $id = $_POST['id'];

    try {
        // CALL proceduri granulare
        $con->prepare("CALL modifica_titlu_imagine(?, ?)")->execute([$id, $_POST['titlu']]);
        $con->prepare("CALL modifica_descriere_imagine(?, ?)")->execute([$id, $_POST['descriere']]);
        $con->prepare("CALL modifica_link_imagine(?, ?)")->execute([$id, $_POST['link_pagina']]);

        if (isset($_FILES['imagine']) && $_FILES['imagine']['error'] === 0) {
            $dir = 'uploads/gallery/';
            $filename = uniqid() . '_' . basename($_FILES['imagine']['name']);

            if (move_uploaded_file($_FILES['imagine']['tmp_name'], $dir . $filename)) {
                // MODIFICARE: Aflăm imaginea veche via procedură
                $stmtOld = $con->prepare("CALL select_imagine_dupa_id(?)");
                $stmtOld->execute([$id]);
                $old = $stmtOld->fetch(PDO::FETCH_ASSOC);
                $stmtOld->closeCursor();
                
                if ($old && file_exists($dir . $old['imagine'])) {
                    unlink($dir . $old['imagine']);
                }

                // CALL PROCEDURA: modifica_imagine
                $con->prepare("CALL modifica_imagine(?, ?)")->execute([$id, $filename]);
            }
        }
        $uploadSuccess = true;
    } catch (PDOException $e) {
        $uploadErrors[] = "Eroare la actualizare: " . $e->getMessage();
    }
}

// MODIFICARE: Preluăm datele folosind procedura select_toate_imaginile
$stmtList = $con->query("CALL select_toate_imaginile()");
$images = $stmtList->fetchAll(PDO::FETCH_ASSOC);
$stmtList->closeCursor();
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Admin Panel - Proceduri & Audit</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
</head>
<body class="is-preload">

    <section id="sidebar">
        <div class="inner">
            <nav>
                <ul>
                    <li><a href="index.php">Start</a></li>
                    <li><a href="admin.php">Admin Home</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </section>

    <div id="wrapper">
        <section class="wrapper style1 fullscreen fade-up">
            <div class="inner">
                <h1>Panou Administrare Galerie</h1>
                
                <?php if ($uploadSuccess || isset($_GET['success'])): ?>
                    <div style="background: rgba(0,255,0,0.1); border: 1px solid green; padding: 10px; margin-bottom: 20px;">
                        Operațiunea a fost executată cu succes!
                    </div>
                <?php endif; ?>

                <?php if (!empty($uploadErrors)): ?>
                    <div style="background: rgba(255,0,0,0.1); border: 1px solid red; padding: 10px; margin-bottom: 20px;">
                        <?php foreach($uploadErrors as $e) echo $e . "<br>"; ?>
                    </div>
                <?php endif; ?>

                <div class="box">
                    <h3>Adaugă Lucrare Nouă</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row gtr-uniform">
                            <div class="col-6 col-12-xsmall">
                                <input type="text" name="titlu" placeholder="Titlu lucrare" required />
                            </div>
                            <div class="col-6 col-12-xsmall">
                                <input type="text" name="link_pagina" placeholder="Link (ex: detalii.php)" required />
                            </div>
                            <div class="col-12">
                                <textarea name="descriere" placeholder="Descriere lucrare" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <label>Încarcă Imagine:</label>
                                <input type="file" name="imagine" accept="image/*" required />
                            </div>
                            <div class="col-12">
                                <ul class="actions">
                                    <li><input type="submit" name="add_image" value="Adauga imagine" class="primary" /></li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>

                <hr />

                <h3>Gestionare Lucrări Existente</h3>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Imagine</th>
                                <th>Date Lucrare</th>
                                <th>Acțiuni Procedurale</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($images as $img): ?>
                            <tr>
                                <form method="POST" enctype="multipart/form-data">
                                    <td style="width: 150px;">
                                        <img src="uploads/gallery/<?= htmlspecialchars($img['imagine']) ?>" style="width: 100%; border-radius: 4px;" />
                                        <input type="file" name="imagine" style="font-size: 0.8em; margin-top: 10px;" />
                                    </td>
                                    <td>
                                        <input type="text" name="titlu" value="<?= htmlspecialchars($img['titlu']) ?>" style="margin-bottom: 5px;" />
                                        <input type="text" name="link_pagina" value="<?= htmlspecialchars($img['link_pagina']) ?>" style="margin-bottom: 5px;" />
                                        <textarea name="descriere" rows="2"><?= htmlspecialchars($img['descriere']) ?></textarea>
                                    </td>
                                    <td style="vertical-align: middle;">
                                        <input type="hidden" name="id" value="<?= $img['id'] ?>" />
                                        <button type="submit" name="edit_image" class="button fit small">Actualizează</button>
                                        <a href="?delete_id=<?= $img['id'] ?>" 
                                           class="button primary fit small" 
                                           style="background-color: #e44c65; margin-top: 5px;"
                                           onclick="return confirm('Sigur ștergi? Se va apela sterge_imagine.');">
                                           Șterge
                                        </a>
                                    </td>
                                </form>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
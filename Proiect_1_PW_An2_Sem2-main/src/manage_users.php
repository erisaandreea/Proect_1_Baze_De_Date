<?php
session_start();
require_once __DIR__ . '/connect1.php'; // asigură-te că path-ul e corect

/* Verificare admin */
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php");
    exit();
}

/* ============================= */
/* SELECT TOȚI UTILIZATORII - PROCEDURA */
/* ============================= */
$stmt = $con->prepare("CALL select_utilizatori()");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt->closeCursor();

/* ============================= */
/* UPDATE ROLURI - PROCEDURA 2 PARAMETRI */
/* ============================= */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_role'])) {

    foreach ($_POST['user_id'] as $key => $user_id) {
        $new_role = $_POST['new_role'][$key];

        $stmt = $con->prepare("CALL update_utilizator(:id, :rol)");
        $stmt->execute([
            ':id'  => $user_id,
            ':rol' => $new_role
        ]);
        $stmt->closeCursor();
    }

    echo "<script>alert('Rolurile au fost actualizate!'); window.location.href='manage_users.php';</script>";
    exit();
}

/* ============================= */
/* ȘTERGERE TABLOU - PROCEDURA */
/* ============================= */
if (isset($_GET['delete_artwork_id'])) {

    $delete_id = $_GET['delete_artwork_id'];

    // Re-SELECT utilizatori prin procedură
    $stmt = $con->prepare("CALL select_utilizatori()");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    foreach ($users as $user) {
        if ($user['id'] == $delete_id && $user['artwork_filename']) {

            $file_path = 'uploads/artwork/' . $user['artwork_filename'];

            if (file_exists($file_path)) {
                unlink($file_path);
            }

            // Apel procedură pentru ștergere artwork
            $stmt = $con->prepare("CALL sterge_artwork(:id)");
            $stmt->execute([':id' => $delete_id]);
            $stmt->closeCursor();

            echo "<script>alert('Tabloul a fost șters!'); window.location.href='manage_users.php';</script>";
            exit();
        }
    }
}

/* ============================= */
/* ȘTERGERE UTILIZATOR - PROCEDURA */
/* ============================= */
if (isset($_GET['delete_id'])) {

    $delete_id = $_GET['delete_id'];

    $stmt = $con->prepare("CALL sterge_utilizator(:id)");
    $stmt->execute([':id' => $delete_id]);
    $stmt->closeCursor();

    echo "<script>alert('Utilizator șters!'); window.location.href='manage_users.php';</script>";
    exit();
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Gestionare Utilizatori - Admin</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        .small-button { padding: 5px 10px; font-size: 12px; margin: 3px; }
        .button-container { margin-top: 20px; text-align: center; }
    </style>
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
                <li><a href="contact.php">Contact</a></li>
                <li><a href="admin.php">Panou Admin</a></li>
                <li><a href="logout_confirm.php">Delogare</a></li>
            </ul>
        </nav>
    </div>
</section>

<!-- Wrapper -->
<div id="wrapper">
    <section id="intro" class="wrapper style1 fullscreen fade-up">
        <div class="inner">
            <h1>Gestionare Utilizatori</h1>
            <p>Vizualizați și editați utilizatorii înregistrați pe site.</p>
        </div>
    </section>

    <section id="admin-content" class="wrapper style2 fade-up">
        <div class="inner">
            <h2>Utilizatori Activ</h2>

            <form method="POST" action="manage_users.php">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nume</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Tablou</th>
                            <th>Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $row): ?>
                                <tr>
                                    <td>
                                        <?php echo $row['id']; ?>
                                        <input type="hidden" name="user_id[]" value="<?php echo $row['id']; ?>">
                                    </td>
                                    <td><?php echo $row['nume']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td>
                                        <select name="new_role[]">
                                            <option value="user" <?php echo ($row['rol'] == 'user') ? 'selected' : ''; ?>>user</option>
                                            <option value="admin" <?php echo ($row['rol'] == 'admin') ? 'selected' : ''; ?>>admin</option>
                                        </select>
                                    </td>
                                    <td>
                                        <?php echo ($row['artwork_filename']) ? "<img src='uploads/artwork/{$row['artwork_filename']}' style='width:100px;' alt='Poza utilizator'>" : "Nu există poză"; ?>
                                    </td>
                                    <td class="action-buttons">
                                        <?php if ($row['artwork_filename']): ?>
                                            <a href="manage_users.php?delete_artwork_id=<?php echo $row['id']; ?>" class="button small-button" onclick="return confirm('Sigur vrei să ștergi tabloul?')">Șterge T</a>
                                        <?php endif; ?>
                                        <a href="manage_users.php?delete_id=<?php echo $row['id']; ?>" class="button small-button" onclick="return confirm('Sigur vrei să ștergi acest utilizator?')">Șterge U</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">Nu există utilizatori înregistrați.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="button-container">
                    <button type="submit" name="update_role" class="button small-button">Salvează Modificările</button>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- Footer -->
<footer id="footer" class="wrapper style1-alt">
    <div class="inner">
        <ul class="menu">
            <li>&copy; Untitled. All rights reserved.</li>
            <li>Design: <a href="https://www.instagram.com/cioco_art/" target="_blank">Erisa-Andreea</a></li>
        </ul>
    </div>
</footer>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/jquery.scrollex.min.js"></script>
<script src="assets/js/jquery.scrolly.min.js"></script>
<script src="assets/js/browser.min.js"></script>
<script src="assets/js/breakpoints.min.js"></script>
<script src="assets/js/util.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
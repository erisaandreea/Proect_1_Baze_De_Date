<?php
session_start();
include('connect1.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nume = trim($_POST['nume']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $recaptcha_response = $_POST['g-recaptcha-response'];

    if (!$nume || !$email || !$password) {
        header("Location: get.php?error=" . urlencode("Completează toate câmpurile."));
        exit();
    }

    // 🔐 Verificare reCAPTCHA
    $recaptcha_secret = "6LcqFiIrAAAAAJ4ndiFp04IFH1lRdEw75eQazGkj";

    if (!$recaptcha_response) {
        header("Location: get.php?error=" . urlencode("Completează verificarea CAPTCHA."));
        exit();
    }

    $url = "https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);

    $captcha = json_decode($response);

    if (!$captcha->success) {
        header("Location: get.php?error=" . urlencode("Verificarea reCAPTCHA a eșuat."));
        exit();
    }

    try {

        // 🔎 LOGIN - apel procedură
        $stmt = $con->prepare("CALL login_utilizator(?)");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        if ($user) {

            // Verificare parolă
            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['nume'] = $user['nume'];
                $_SESSION['rol'] = $user['rol'];

                // Remember me
                if (isset($_POST['rememberMe'])) {

                    $remember_token = bin2hex(random_bytes(16));

                    $stmt = $con->prepare("CALL update_remember_token(?, ?)");
                    $stmt->execute([$email, $remember_token]);
                    $stmt->closeCursor();

                    setcookie("remember_token", $remember_token, time() + (30 * 24 * 60 * 60), "/");
                }

                if ($_SESSION['rol'] == 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: pagina1.php");
                }
                exit();

            } else {
                header("Location: get.php?error=" . urlencode("Parola este greșită."));
                exit();
            }

        } else {

            // 🆕 CREARE CONT prin procedură
            $passwordHashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $con->prepare("CALL adauga_utilizator(?, ?, ?, ?)");
            $stmt->execute([$nume, $email, $passwordHashed, 'user']);
            $stmt->closeCursor();

            $_SESSION['user_id'] = $con->lastInsertId();
            $_SESSION['email'] = $email;
            $_SESSION['nume'] = $nume;
            $_SESSION['rol'] = 'user';

            // Remember me
            if (isset($_POST['rememberMe'])) {

                $remember_token = bin2hex(random_bytes(16));

                $stmt = $con->prepare("CALL update_remember_token(?, ?)");
                $stmt->execute([$email, $remember_token]);
                $stmt->closeCursor();

                setcookie("remember_token", $remember_token, time() + (30 * 24 * 60 * 60), "/");
            }

            header("Location: pagina1.php");
            exit();
        }

    } catch(PDOException $e) {
        echo "Eroare: " . $e->getMessage();
    }
}
?>
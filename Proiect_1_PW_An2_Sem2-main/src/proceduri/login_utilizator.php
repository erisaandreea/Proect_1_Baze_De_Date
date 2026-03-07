<?php
include_once __DIR__ . '/../connect1.php';

try {

    $con->exec("DROP PROCEDURE IF EXISTS login_utilizator");

    $con->exec("
        CREATE PROCEDURE login_utilizator(
            IN p_email VARCHAR(150)
        )
        BEGIN
            SELECT * FROM utilizatori
            WHERE email = p_email;
        END
    ");

} catch(PDOException $e) {
    echo $e->getMessage();
}
?>
<?php
include_once __DIR__ . '/../connect1.php';

try {

    $con->exec("DROP PROCEDURE IF EXISTS update_remember_token");

    $con->exec("
        CREATE PROCEDURE update_remember_token(
            IN p_email VARCHAR(150),
            IN p_token VARCHAR(255)
        )
        BEGIN
            UPDATE utilizatori
            SET remember_token = p_token
            WHERE email = p_email;
        END
    ");

} catch(PDOException $e) {
    echo $e->getMessage();
}
?>
<?php
include_once __DIR__ . '/../connect1.php';

try {

    $con->exec("DROP PROCEDURE IF EXISTS sterge_utilizator");

    $con->exec("
        CREATE PROCEDURE sterge_utilizator(
            IN p_id INT
        )
        BEGIN
            DELETE FROM utilizatori
            WHERE id = p_id;
        END
    ");

} catch(PDOException $e) {
    echo $e->getMessage();
}
?>
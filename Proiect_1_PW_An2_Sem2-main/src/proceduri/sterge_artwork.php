<?php
include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP PROCEDURE IF EXISTS sterge_artwork");

    $con->exec("
        CREATE PROCEDURE sterge_artwork(IN p_id INT)
        BEGIN
            UPDATE utilizatori
            SET artwork_filename = NULL
            WHERE id = p_id;
        END
    ");
} catch(PDOException $e) {
    echo $e->getMessage();
}
?>
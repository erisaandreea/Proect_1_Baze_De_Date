<?php
include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP PROCEDURE IF EXISTS sterge_imagine");
    $con->exec("
        CREATE PROCEDURE sterge_imagine(IN p_id INT)
        BEGIN
            DELETE FROM imagini WHERE id = p_id;
        END
    ");
} catch(PDOException $e) {
    echo "Eroare procedura stergere: " . $e->getMessage();
}
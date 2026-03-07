<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP PROCEDURE IF EXISTS modifica_descriere_imagine");

    $con->exec("
        CREATE PROCEDURE modifica_descriere_imagine(IN p_id INT, IN p_descriere TEXT)
        BEGIN
            UPDATE imagini SET descriere = p_descriere WHERE id = p_id;
        END
    ");
} catch(PDOException $e) { echo "Eroare: " . $e->getMessage(); }
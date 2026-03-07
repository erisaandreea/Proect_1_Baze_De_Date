<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP PROCEDURE IF EXISTS modifica_titlu_imagine");
    $con->exec("
        CREATE PROCEDURE modifica_titlu_imagine(IN p_id INT, IN p_titlu VARCHAR(255))
        BEGIN
            UPDATE imagini SET titlu = p_titlu WHERE id = p_id;
        END
    ");
} catch(PDOException $e) { echo "Eroare: " . $e->getMessage(); }
<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP PROCEDURE IF EXISTS modifica_imagine");
    
    $con->exec("
        CREATE PROCEDURE modifica_imagine(IN p_id INT, IN p_imagine VARCHAR(255))
        BEGIN
            UPDATE imagini SET imagine = p_imagine WHERE id = p_id;
        END
    ");
} catch(PDOException $e) { echo "Eroare: " . $e->getMessage(); }
<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP PROCEDURE IF EXISTS select_toate_imaginile");
    $con->exec("
        CREATE PROCEDURE select_toate_imaginile()
        BEGIN
            -- Luăm totul ordonat descrescător (cele mai noi primele)
            SELECT * FROM imagini ORDER BY id DESC;
        END
    ");
} catch(PDOException $e) { echo "Eroare: " . $e->getMessage(); }
<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP PROCEDURE IF EXISTS modifica_link_imagine");
    $con->exec("
        CREATE PROCEDURE modifica_link_imagine(IN p_id INT, IN p_link VARCHAR(255))
        BEGIN
            UPDATE imagini SET link_pagina = p_link WHERE id = p_id;
        END
    ");
} catch(PDOException $e) { echo "Eroare: " . $e->getMessage(); }
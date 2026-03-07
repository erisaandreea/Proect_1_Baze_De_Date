<?php
include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP PROCEDURE IF EXISTS adauga_imagine");
    $con->exec("
        CREATE PROCEDURE adauga_imagine(
            IN p_titlu VARCHAR(255),
            IN p_descriere TEXT,
            IN p_imagine VARCHAR(255),
            IN p_link VARCHAR(255)
        )
        BEGIN
            INSERT INTO imagini (titlu, descriere, imagine, link_pagina, data_adaugare)
            VALUES (p_titlu, p_descriere, p_imagine, p_link, NOW());
        END
    ");
} catch(PDOException $e) {
    echo "Eroare procedura adaugare: " . $e->getMessage();
}
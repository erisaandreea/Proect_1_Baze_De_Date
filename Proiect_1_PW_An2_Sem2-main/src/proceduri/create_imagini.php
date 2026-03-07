<?php
include_once __DIR__ . '/../connect1.php';

try {

    // ștergem procedura dacă există
    $con->exec("DROP PROCEDURE IF EXISTS CreateImagini");

    // creăm procedura
    $con->exec("
        CREATE PROCEDURE CreateImagini()
        BEGIN
            CREATE TABLE IF NOT EXISTS imagini (
                id INT AUTO_INCREMENT PRIMARY KEY,
                titlu VARCHAR(255) NOT NULL,
                descriere TEXT NULL,
                imagine VARCHAR(255) NOT NULL,
                link_pagina VARCHAR(255) NULL,
                data_adaugare DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        END
    ");

    // apelăm procedura
    $con->exec("CALL CreateImagini()");

} catch(PDOException $e) {
    echo "Eroare: " . $e->getMessage();
}
?>
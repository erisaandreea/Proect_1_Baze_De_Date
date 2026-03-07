<?php
include_once __DIR__ . '/../connect1.php';

try {

    // Ștergem procedura dacă există
    $con->exec("DROP PROCEDURE IF EXISTS CreateUtilizatori");

    // Creăm procedura
    $con->exec("
        CREATE PROCEDURE CreateUtilizatori()
        BEGIN
            CREATE TABLE IF NOT EXISTS utilizatori (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nume VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL,
                password VARCHAR(255) NOT NULL,
                rol VARCHAR(20) NOT NULL DEFAULT 'user',
                remember_token VARCHAR(255) NULL,
                artwork_filename VARCHAR(255) NULL,
                UNIQUE (email)
            );
        END
    ");

    // Apelăm procedura
    $con->exec("CALL CreateUtilizatori()");

} catch(PDOException $e) {
    echo "Eroare: " . $e->getMessage();
}
?>
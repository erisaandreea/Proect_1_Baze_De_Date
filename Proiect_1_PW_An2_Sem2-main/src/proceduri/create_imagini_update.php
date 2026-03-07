<?php
include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP PROCEDURE IF EXISTS creeaza_imagini_update");
    $con->exec("
        CREATE PROCEDURE creeaza_imagini_update()
        BEGIN
            CREATE TABLE IF NOT EXISTS imagini_update (
                id INT AUTO_INCREMENT PRIMARY KEY,
                imagine_id INT NULL,
                titlu_imagine VARCHAR(255) NULL,
                starea VARCHAR(255) NOT NULL,
                data_modificarii TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
        END
    ");
    $con->exec("CALL creeaza_imagini_update()");

} catch(PDOException $e) {
    echo "Eroare la procedura de creare audit: " . $e->getMessage();
}
?>
<?php
include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP PROCEDURE IF EXISTS CreateUtilizatoriUpdate");

    $con->exec("
        CREATE PROCEDURE CreateUtilizatoriUpdate()
        BEGIN
            CREATE TABLE IF NOT EXISTS utilizatori_update (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nume VARCHAR(100),
                starea VARCHAR(255),
                data_modificarii TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
        END
    ");

    $con->exec("CALL CreateUtilizatoriUpdate()");

} catch(PDOException $e) {
    echo "Eroare la crearea tabelului de audit: " . $e->getMessage();
}
?>
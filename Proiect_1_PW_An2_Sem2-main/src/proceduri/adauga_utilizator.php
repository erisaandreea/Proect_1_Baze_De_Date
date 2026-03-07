<?php
include_once __DIR__ . '/../connect1.php';

try {

    $con->exec("DROP PROCEDURE IF EXISTS adauga_utilizator");

    $con->exec("
        CREATE PROCEDURE adauga_utilizator(
            IN p_nume VARCHAR(100),
            IN p_email VARCHAR(150),
            IN p_password VARCHAR(255),
            IN p_rol VARCHAR(20)
        )
        BEGIN
            INSERT INTO utilizatori(nume, email, password, rol)
            VALUES(p_nume, p_email, p_password, p_rol);
        END
    ");


} catch(PDOException $e) {
    echo $e->getMessage();
}
?>
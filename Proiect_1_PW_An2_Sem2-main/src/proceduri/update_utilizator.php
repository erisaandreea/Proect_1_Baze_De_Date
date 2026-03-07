<?php
include_once __DIR__ . '/../connect1.php';

try {

    $con->exec("DROP PROCEDURE IF EXISTS update_utilizator");

    $con->exec("
        CREATE PROCEDURE update_utilizator(
    IN p_id INT,
    IN p_rol VARCHAR(20)
)
BEGIN
    UPDATE utilizatori
    SET rol = p_rol
    WHERE id = p_id;
END
    ");
} catch(PDOException $e) {
    echo $e->getMessage();
}
?>
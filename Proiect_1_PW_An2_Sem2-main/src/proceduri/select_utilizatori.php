<?php

include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP PROCEDURE IF EXISTS select_utilizatori");

    $con->exec("
        CREATE PROCEDURE select_utilizatori()
        BEGIN
            SELECT * FROM utilizatori ORDER BY id;
        END
    ");
} catch(PDOException $e) {
    echo $e->getMessage();
}
?>
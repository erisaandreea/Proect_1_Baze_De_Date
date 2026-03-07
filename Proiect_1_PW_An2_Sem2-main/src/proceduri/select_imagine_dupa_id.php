<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP PROCEDURE IF EXISTS select_imagine_dupa_id");
    $con->exec("
        CREATE PROCEDURE select_imagine_dupa_id(IN p_id INT)
        BEGIN
            SELECT * FROM imagini WHERE id = p_id;
        END
    ");
} catch(PDOException $e) { echo "Eroare: " . $e->getMessage(); }
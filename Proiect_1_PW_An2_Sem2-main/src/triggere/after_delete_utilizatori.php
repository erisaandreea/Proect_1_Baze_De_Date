<?php
include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP TRIGGER IF EXISTS after_delete_utilizatori");

    $sql = "CREATE TRIGGER after_delete_utilizatori 
            AFTER DELETE ON utilizatori 
            FOR EACH ROW 
            BEGIN 
                INSERT INTO utilizatori_update (nume, starea) 
                VALUES (OLD.nume, 'STERGERE FINALA: Datele au fost eliminate cu succes');
            END";

    $con->exec($sql);
    
} catch (PDOException $e) {
    echo "Eroare PDO After Delete: " . $e->getMessage();
}
?>
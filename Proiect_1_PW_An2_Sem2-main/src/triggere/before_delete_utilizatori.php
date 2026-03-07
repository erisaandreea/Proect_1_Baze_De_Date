<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS before_delete_utilizatori");
    $sql = "CREATE TRIGGER before_delete_utilizatori 
            BEFORE DELETE ON utilizatori 
            FOR EACH ROW 
            BEGIN 
                INSERT INTO utilizatori_update (nume, starea) 
                VALUES (OLD.nume, 'STERGERE: Utilizator sters din sistem');
            END";
    $con->exec($sql);
} catch (PDOException $e) { echo "Eroare: " . $e->getMessage(); }
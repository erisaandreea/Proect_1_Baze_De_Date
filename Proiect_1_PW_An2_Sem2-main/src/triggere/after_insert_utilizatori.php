<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS after_insert_utilizatori");
    $sql = "CREATE TRIGGER after_insert_utilizatori 
            AFTER INSERT ON utilizatori 
            FOR EACH ROW 
            BEGIN 
                INSERT INTO utilizatori_update (nume, starea) 
                VALUES (NEW.nume, 'ADAUGARE: Utilizator nou creat');
            END";
    $con->exec($sql);
} catch (PDOException $e) { echo "Eroare: " . $e->getMessage(); }
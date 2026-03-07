<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS after_insert_image");
    $sql = "CREATE TRIGGER after_insert_image 
            AFTER INSERT ON imagini 
            FOR EACH ROW 
            BEGIN 
                INSERT INTO imagini_update (imagine_id, titlu_imagine, starea) 
                VALUES (NEW.id, NEW.titlu, 'ADAUGARE: Imagine noua incarcata');
            END";
    $con->exec($sql);
} catch (PDOException $e) { echo "Eroare: " . $e->getMessage(); }
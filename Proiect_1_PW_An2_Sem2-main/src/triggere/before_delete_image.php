<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS before_delete_image");
    $sql = "CREATE TRIGGER before_delete_image 
            BEFORE DELETE ON imagini 
            FOR EACH ROW 
            BEGIN 
                INSERT INTO imagini_update (imagine_id, titlu_imagine, starea) 
                VALUES (OLD.id, OLD.titlu, 'STERGERE: Imagine eliminata definitiv');
            END";
    $con->exec($sql);
} catch (PDOException $e) { echo "Eroare: " . $e->getMessage(); }
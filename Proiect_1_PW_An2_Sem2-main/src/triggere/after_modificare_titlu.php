<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS after_modificare_titlu");
    $con->exec("
        CREATE TRIGGER after_modificare_titlu 
        AFTER UPDATE ON imagini 
        FOR EACH ROW 
        BEGIN 
            -- Verificăm dacă doar titlul s-a schimbat
            IF OLD.titlu <> NEW.titlu THEN
                INSERT INTO imagini_update (imagine_id, titlu_imagine, starea) 
                VALUES (NEW.id, NEW.titlu, CONCAT('MODIFICARE TITLU: Din \"', OLD.titlu, '\" in \"', NEW.titlu, '\"'));
            END IF;
        END");
} catch (PDOException $e) { echo "Eroare Trigger Titlu: " . $e->getMessage(); }
<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS after_modifica_imagine");
    $con->exec("
        CREATE TRIGGER after_modifica_imagine 
        AFTER UPDATE ON imagini 
        FOR EACH ROW 
        BEGIN 
            -- Verificăm dacă numele fișierului s-a schimbat
            IF OLD.imagine <> NEW.imagine THEN
                INSERT INTO imagini_update (imagine_id, titlu_imagine, starea) 
                VALUES (NEW.id, NEW.titlu, CONCAT('MODIFICARE FISIER: S-a schimbat poza in ', NEW.imagine));
            END IF;
        END");
} catch (PDOException $e) { echo "Eroare Trigger Imagine: " . $e->getMessage(); }
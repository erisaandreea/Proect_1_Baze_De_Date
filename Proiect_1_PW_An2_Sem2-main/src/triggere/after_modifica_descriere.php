<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS after_modifica_descriere");
    $con->exec("
        CREATE TRIGGER after_modifica_descriere 
        AFTER UPDATE ON imagini 
        FOR EACH ROW 
        BEGIN 
            -- Verificăm dacă descrierea s-a schimbat
            IF OLD.descriere <> NEW.descriere THEN
                INSERT INTO imagini_update (imagine_id, titlu_imagine, starea) 
                VALUES (NEW.id, NEW.titlu, 'MODIFICARE DESCRIERE: Textul a fost actualizat');
            END IF;
        END");
} catch (PDOException $e) { echo "Eroare Trigger Descriere: " . $e->getMessage(); }
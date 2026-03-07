<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS after_update_utilizatori");
    $sql = "CREATE TRIGGER after_update_utilizatori 
            AFTER UPDATE ON utilizatori 
            FOR EACH ROW 
            BEGIN 
                -- Logica pentru schimbare de rol
                IF OLD.rol <> NEW.rol THEN
                    INSERT INTO utilizatori_update (nume, starea) 
                    VALUES (NEW.nume, CONCAT('MODIFICARE: Rol schimbat din ', OLD.rol, ' in ', NEW.rol));
                END IF;
                
                -- Logica pentru artwork (daca e stearsa poza)
                IF OLD.artwork_filename IS NOT NULL AND NEW.artwork_filename IS NULL THEN
                    INSERT INTO utilizatori_update (nume, starea) 
                    VALUES (NEW.nume, 'MODIFICARE: Artwork eliminat');
                END IF;
            END";
    $con->exec($sql);
} catch (PDOException $e) { echo "Eroare: " . $e->getMessage(); }
<?php
include_once __DIR__ . '/../connect1.php';

try {
    $con->exec("DROP TRIGGER IF EXISTS after_logout_utilizatori");

    $sql = "CREATE TRIGGER after_logout_utilizatori 
            AFTER UPDATE ON utilizatori 
            FOR EACH ROW 
            BEGIN 
                IF OLD.remember_token IS NOT NULL AND NEW.remember_token IS NULL THEN
                    INSERT INTO utilizatori_update (nume, starea) 
                    VALUES (OLD.nume, 'LOGOUT: Utilizatorul a iesit din sistem');
                END IF;
            END";

    $con->exec($sql);
} catch (PDOException $e) {
    echo "Eroare Trigger Logout: " . $e->getMessage();
}
?>
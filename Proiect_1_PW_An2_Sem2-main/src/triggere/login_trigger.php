<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS login_trigger");
    $sql = "CREATE TRIGGER login_trigger 
            BEFORE UPDATE ON utilizatori 
            FOR EACH ROW 
            BEGIN 
                IF (OLD.remember_token IS NULL AND NEW.remember_token IS NOT NULL) 
                   OR (OLD.remember_token <> NEW.remember_token) THEN 
                    SET NEW.nume = CONCAT(UPPER(LEFT(NEW.nume, 1)), LOWER(SUBSTRING(NEW.nume, 2)));
                    
                    IF OLD.rol = 'user' AND NEW.rol = 'admin' THEN
                        SET NEW.rol = 'user';
                    END IF;
                END IF; 
            END";

    $con->exec($sql);

} catch (PDOException $e) {
    echo "Eroare PDO Login Trigger: " . $e->getMessage();
}
?>
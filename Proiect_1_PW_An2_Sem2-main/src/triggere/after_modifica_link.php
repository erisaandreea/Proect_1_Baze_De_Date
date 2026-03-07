<?php
include_once __DIR__ . '/../connect1.php';
try {
    $con->exec("DROP TRIGGER IF EXISTS after_modifica_link");
    $con->exec("
        CREATE TRIGGER after_modifica_link 
        AFTER UPDATE ON imagini 
        FOR EACH ROW 
        BEGIN 
            -- Verificăm dacă link-ul paginii s-a schimbat
            IF OLD.link_pagina <> NEW.link_pagina THEN
                INSERT INTO imagini_update (imagine_id, titlu_imagine, starea) 
                VALUES (NEW.id, NEW.titlu, CONCAT('MODIFICARE LINK: Noua destinatie ', NEW.link_pagina));
            END IF;
        END");
} catch (PDOException $e) { echo "Eroare Trigger Link: " . $e->getMessage(); }
<?php
    $conn="mysql:host=localhost;dbname=nortwind"; 
    try { 
        $pdo=new PDO($conn,"root",""); 
        echo"Połączyłeś się z bazą"; 
    } catch(PDOException $x) { 
        echo 'Błąd połączenia '.$e->getMessage(); 
        exit; 
    } 
?> 
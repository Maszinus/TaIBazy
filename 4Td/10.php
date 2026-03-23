<?php 
    $conn="mysql:host=localhost;dbname=nortwind"; 
    try { 
        $pdo=new PDO($conn,"root",""); 
        $zapytanie1=$pdo->query('select imie, nazwisko, data_urodzenia,kraj 
        from pracownicy order by data_urodzenia desc'); 
        foreach ($zapytanie1 as $rekord) { 
            echo $rekord['imie']." ".$rekord['nazwisko']." 
            ".$rekord['data_urodzenia']." ".$rekord['kraj']."<br>"; 
        } 
    } 
        catch(PDOException $x) 
    { 
        echo 'Błąd połączenia '.$e->getMessage(); 
        exit; 
    } 
?> 
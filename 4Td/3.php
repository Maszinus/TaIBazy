<?php 
    $conn=@mysqli_connect('localhost','root','','nortwind'); 
    if (!$conn) { 
        exit("Błąd połączenia z serwerem"); 
    } else { 
        $wynik1=mysqli_query($conn,'SELECT imie,nazwisko,data_urodzenia FROM 
        pracownicy WHERE imie="Damian" '); 
        $w=mysqli_fetch_array($wynik1); 
        echo "Wynikiem zapytania jest: ".$w['imie'].' '.$w['nazwisko'].' 
        '.$w['data_urodzenia']; 
        mysqli_close($conn); 
    }   
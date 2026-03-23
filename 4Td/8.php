<?php
    $conn = mysqli_connect("localhost","root","","nortwind");
    if (!$conn){
        exit("Błąd połączenia z serwerem");
    } else {
        $query1="INSERT INTO pracownicy (imie, nazwisko, data_urodzenia) VALUES ( 'Katarzyna', 'Dymna', '1980-11-15')"; 
        mysqli_query($conn,$query1) 
        or die('Błędne zapytanie'); 
        $ile_rekordow=mysqli_affected_rows($conn); 
        echo "Liczba dodanych rekordów: $ile_rekordow"; 
        mysqli_close($conn); 
    } 
?>
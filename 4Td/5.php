<?php 
    $conn=@mysqli_connect('localhost','root','','nortwind'); 
        if (!$conn) { 
        exit("Błąd połączenia z serwerem"); 
        } else { 
            $query1="SELECT imie,nazwisko,data_urodzenia,adres FROM pracownicy 
            order by nazwisko"; 
            $result=mysqli_query($conn,$query1) 
            or die('Błędne zapytanie'); 
            $ilosc=mysqli_num_rows($result); 
            for($i=0;$i<$ilosc;$i++) 
            { 
            $row =  mysqli_fetch_array($result); 
            echo $row['imie']." ".$row['nazwisko']." 
            ".$row['data_urodzenia']."<br>"; 
            } 
            mysqli_close($conn); 
        } 
?> 
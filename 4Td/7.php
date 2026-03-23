<?php
    $conn = mysqli_connect("localhost","root","","nortwind");
    if (!$conn){
        exit("Błąd połączenia z serwerem");
    } else {
        $query1 = "SELECT imie,nazwisko,data_urodzenia,adres FROM pracownicy ORDER BY nazwisko";
        $result1=mysqli_query($conn, $query1) 
        or die("Błędne zapytanie");

        $ilosc=mysqli_num_rows($result1);
        echo "<ol>";
        echo "<tr><th>Imie</th><th>Nazwisko</th><th>Data urodzenia</th></tr>";
        for($i=0; $i<$ilosc;$i++){
            $row = mysqli_fetch_array($result1);
            echo "<li>".$row['imie']." ".$row['nazwisko']." ".$row['data_urodzenia']."</li>"; }
            echo "</ol>";
            mysqli_close($conn);
        }
    ?>
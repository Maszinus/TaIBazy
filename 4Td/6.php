<?php 
    $conn=@mysqli_connect('localhost','root','','nortwind'); 
    if (!$conn) { 
        exit("Błąd połączenia z serwerem"); 
        } else { 
            $query1="SELECT imie,nazwisko,data_urodzenia,adres FROM pracownicy order by 
            nazwisko"; 
            $result=mysqli_query($conn,$query1) 
            or die('Błędne zapytanie'); 
            $ilosc=mysqli_num_rows($result); 
            echo '<table border="1">'; 
            echo '<tr><th>Imie</th><th>Nazwisko</th><th>Data urodzenia</th></tr>'; 
            for($i=0;$i<$ilosc;$i++) {
                $row = mysqli_fetch_array($result); 
                echo "<tr><td>".$row['imie']."</td><td>".$row['nazwisko']."</td><td>".$row['data_urodzenia' ]."</td></tr>";  } 
            echo '</ table >';  
            mysqli_close($conn); 
        } 
?>
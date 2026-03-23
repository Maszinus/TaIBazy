<?php 
    $conn=@mysqli_connect('localhost','root','','nortwind'); 
    
    if (!$conn) { 
    exit("Błąd połączenia z serwerem"); } 
    else { 
    echo "Połączyłeś sie z bazą Nortwind"; }

    mysqli_close($conn); 
?>
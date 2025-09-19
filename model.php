<?php
$conn = new mysqli($servername, $username, $password, $dbname);


function zapisz_dane($db, $post){
    $sql = "INSERT INTO produkty (nazwa, cena) VALUES ('" . $post["nazwa"] . "', '" . $post["cena"] . "')";
    $db->query($sql);
}
   
function pobierz($conn){
		 $result=$conn-> query("SELECT * FROM produkty");
		 $wyswietl = [];
         while($w = $result->fetch_assoc()){
            array_push($wyswietl, $w);
         }
         return $wyswietl;
}


?>
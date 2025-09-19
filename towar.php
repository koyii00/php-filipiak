<?php

include('config.php');
include('model.php');


if (isset($_POST['zapisz'])){ 
	zapisz_dane($conn, $_POST);
}
  

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Lista produktów</title>
</head>
<body>
    <h1>Lista produktów</h1>

    <form method="post" action="towar.php">
	<label for="nazwa">nazwa</label>
	<input type="text" name="nazwa">
	<label for="cena">cena</label>
	<input type="text" name="cena">
	<input type="submit" name="zapisz" value="zapisz">
    </form>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nazwa</th>
            <th>Cena</th>
        </tr>
        <?php
        $tablica = pobierz($conn);
        for($i = 0; $i < count($tablica); $i++) {?>
        <tr>
            <td><?php echo $tablica[$i]['nazwa'] . "<br>";?></td>
            <td><?php echo $tablica[$i]['cena'] . "<br";?></td>
        </tr>
        <?php
        };
        ?>
    </table>
</body>
</html>

<?php
// Zamknięcie połączenia
$conn->close();
?>
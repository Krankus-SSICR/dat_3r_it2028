<?php require "database.php"; 
$sql = "SELECT * FROM videohry";
$videohry = $conn->query($sql); 
if(isset($_POST["pridat"])){
    $nazev = $_POST["nazev"];
    $zanr = $_POST["zanr"];
    $rok = $_POST["rok"];
    $sqlPridat = "INSERT INTO videohry(nazev, zanr, rok_vydani) VALUES('$nazev', '$zanr', '$rok')";
    $pridat = $conn->query($sqlPridat);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Přehled videoher</title>
</head>
<body>
    <form action="index.php" method="POST">
        <input type="text" placeholder="Název hry" name="nazev"><br><br>
        <input type="text" placeholder="Žánr" name="zanr"><br><br>
        <input type="text" placeholder="Rok vydání" name="rok"><br><br>
        <input type="submit" value="Přidat hru" name="pridat">
    </form>
    <br>

    <table border="2px" width="75%">
        <tr>
            <th>Název</th>
            <th>Žánr</th>
            <th>Rok vydání</th>
        </tr>
        <?php foreach($videohry as $videohra):?>
        <tr>
            <td><?= $videohra["nazev"]; ?></td>
            <td><?= $videohra["zanr"]; ?></td>
            <td><?= $videohra["rok_vydani"]; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
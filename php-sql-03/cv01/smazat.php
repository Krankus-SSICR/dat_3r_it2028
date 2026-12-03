<?php 
require "database.php";
// přeseneme hodnotu id z tabulky db pomocí funkce GET ze souboru index.php
$id = $_GET["id"];

$smazat = $conn->prepare("DELETE FROM knihovna WHERE id = ?");
$smazat->bind_param("i", $id);
$smazat->execute();
$smazat->get_result();


?>
<?php
session_start();
if(!isset($_SESSION["user"])){
    header("Location: ./index.php");
}


$_SESSION["morp"] = [ 
    ["","",""],
    ["","",""],
    ["","",""],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Vous etes connecté <?=  $_SESSION["user"]["prenom"] . " " . $_SESSION["user"]["name"] ?></h1>
    </header>
</body>
</html>
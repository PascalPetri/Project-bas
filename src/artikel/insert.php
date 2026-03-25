<?php
require '../../vendor/autoload.php';
use Bas\classes\Artikel;

$artikel = new Artikel();

if(isset($_POST['insert'])){

    $data = [
        'artOmschrijving' => $_POST['omschrijving'],
        'artInkoop' => $_POST['inkoop'],
        'artVerkoop' => $_POST['verkoop'],
        'artVoorraad' => $_POST['voorraad']
    ];

    if($artikel->insertArtikel($data)){
        header("Location: read.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Artikelen</title>
    <link rel="stylesheet" href="../CSS/artikel_insert.css">
</head>

<h1>Artikel toevoegen</h1>
<body>

<form method="POST">
    Omschrijving: <input type="text" name="omschrijving"><br>
    Inkoopprijs: <input type="number" step="0.01" name="inkoop"><br>
    Verkoopprijs: <input type="number" step="0.01" name="verkoop"><br>
    Voorraad: <input type="number" name="voorraad"><br>

    
     <div class="button-group">
        <input type="submit" name="insert" value="Toevoegen">
        <a href="read.php" class="btn-back">Terug</a>
    </div>
</form>
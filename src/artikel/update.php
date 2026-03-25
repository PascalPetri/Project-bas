<?php
require '../../vendor/autoload.php';
use Bas\classes\Artikel;

$artikel = new Artikel();

if(!isset($_GET['id'])){
    die("Geen artikel gekozen");
}

$id = $_GET['id'];
$data = $artikel->getArtikelById($id);

if(isset($_POST['update'])){

    $newData = [
        'artId' => $id,
        'artOmschrijving' => $_POST['omschrijving'],
        'artInkoop' => $_POST['inkoop'],
        'artVerkoop' => $_POST['verkoop'],
        'artVoorraad' => $_POST['voorraad']
    ];

    if($artikel->updateArtikel($newData)){
        header("Location: read.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Artikelen Bewerken</title>
    <link rel="stylesheet" href="../CSS/artikel_update.css">
</head>
<body>

<h1>Artikel Bewerken</h1>

<form method="POST">
    Omschrijving: <input type="text" name="omschrijving" value="<?= $data['artOmschrijving'] ?>"><br>
    Inkoopprijs: <input type="number" step="0.01" name="inkoop" value="<?= $data['artInkoop'] ?>"><br>
    Verkoopprijs: <input type="number" step="0.01" name="verkoop" value="<?= $data['artVerkoop'] ?>"><br>
    Voorraad: <input type="number" name="voorraad" value="<?= $data['artVoorraad'] ?>"><br>

    <div class="button-group">
    <input type="submit" name="update" value="Opslaan">
    <a href="read.php" class="btn-back">Terug</a>
    
</div>
</form>

</body>
</html>
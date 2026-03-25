<?php
require '../../vendor/autoload.php';
use Bas\classes\Artikel;

$artikel = new Artikel();
$resultaten = $artikel->getArtikelen();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Artikelen</title>
    <link rel="stylesheet" href="../CSS/artikel_read.css">
</head>
<body>

<h1>Artikelen</h1>

<a href="insert.php">Nieuw artikel toevoegen</a><br><br>
<a href="index.html">Home</a><br><br>

<table border="1">
<tr>
    <th>Omschrijving</th>
    <th>Inkoop</th>
    <th>Verkoop</th>
    <th>Voorraad</th>
    <th>Acties</th>
</tr>

<?php foreach($resultaten as $row): ?>
<tr>
    <td><?= $row['artOmschrijving'] ?></td>
    <td><?= $row['artInkoop'] ?></td>
    <td><?= $row['artVerkoop'] ?></td>
    <td><?= $row['artVoorraad'] ?></td>
    <td>
        <a href="update.php?id=<?= $row['artId'] ?>">Edit</a>
        <a href="delete.php?id=<?= $row['artId'] ?>" onclick="return confirm('Weet je het zeker?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
<!--
	Auteur: Studentnaam
	Function: home page CRUD Klant
-->
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Crud</title>
    <link rel="stylesheet" href="../CSS/read.css">
</head>

<body>
	<h1>CRUD Klant</h1>

	<nav>
		<a href='../index.html'>Home</a><br>
		<a href='insert.php'>Toevoegen nieuwe klant</a><br><br>
	</nav>

	<!-- 🔍 ZOEK FORMULIER -->
	<form method="GET">
		<input type="text" name="zoek" placeholder="Zoek klantnaam...">
		<input type="submit" value="Zoek">
	</form>

<?php

require '../../vendor/autoload.php';
use Bas\classes\Klant;

$klant = new Klant();

// 🔍 ALS ER GEZOCHT WORDT
if(isset($_GET['zoek']) && !empty($_GET['zoek'])){
	
	$resultaten = $klant->searchKlant($_GET['zoek']);

	echo "<h2>Zoekresultaten:</h2>";

	if($resultaten){
		echo "<table border='1'>";
		echo "<tr>
				<th>klantId</th>
				<th>klantNaam</th>
				<th>klantEmail</th>
				<th>klantAdres</th>
				<th>klantPostcode</th>
				<th>klantWoonplaats</th>
				<th>Acties</th>
			  </tr>";

		foreach($resultaten as $row){
			echo "<tr>";
			echo "<td>" . $row['klantId'] . "</td>";
			echo "<td>" . $row['klantNaam'] . "</td>";
			echo "<td>" . $row['klantEmail'] . "</td>";
			echo "<td>" . ($row['klantAdres'] ?? '') . "</td>";
			echo "<td>" . ($row['klantPostcode'] ?? '') . "</td>";
			echo "<td>" . ($row['klantWoonplaats'] ?? '') . "</td>";
			echo "<td>
				<a href='update.php?id=" . $row['klantId'] . "'>Wijzig</a> | 
				<a href='delete.php?id=" . $row['klantId'] . "' onclick='return confirm(\"Weet u het zeker?\")'>Verwijderen</a>
			</td>";
			echo "</tr>";
		}

		echo "</table>";
	} else {
		echo "Geen resultaten gevonden";
	}

} else {
	// 📄 NORMALE OVERZICHT
	$klant->crudKlant();
}

?>

</body>
</html>
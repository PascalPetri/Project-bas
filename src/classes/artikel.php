<?php
// auteur: studentnaam
// functie: definitie class Artikel

namespace Bas\classes;

use Bas\classes\Database;
use Bas\classes\TableHelper;
use PDO;
use PDOException;

class Artikel extends Database {

	public $artikelId;
	public $artOmschrijving;
	public $artInkoop;
	public $artVerkoop;
	public $artVoorraad;
	public $artMinVoorraad;
	public $artMaxVoorraad;
	public $artLocatie;

	private $table_name = "artikel";

	// =========================
	// CRUD OVERZICHT
	// =========================
	public function crudArtikel() : void {
		$lijst = $this->getArtikelen();
		$this->showTable($lijst);
	}

	// =========================
	// READ ALL
	// =========================
	public function getArtikelen() : array {
		try {
			$sql = "SELECT * FROM " . $this->table_name;
			$stmt = self::$conn->query($sql);
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			error_log("Fout bij getArtikelen: " . $e->getMessage());
			return [];
		}
	}

	// =========================
	// READ ONE
	// =========================
	public function getArtikelById($id) {
		try {
			$sql = "SELECT * FROM " . $this->table_name . " WHERE artId = :id";
			$stmt = self::$conn->prepare($sql);
			$stmt->execute(['id' => $id]);
			return $stmt->fetch(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			error_log("Fout bij getArtikelById: " . $e->getMessage());
			return false;
		}
	}

	// =========================
	// TABLE WEERGAVE (GEEN ID TONEN)
	// =========================
	public function showTable($lijst) : void {

		if (empty($lijst)) {
			echo "<p>Geen artikelen gevonden.</p>";
			return;
		}

		$txt = "<table>";

		$txt .= "<tr>
					<th>Omschrijving</th>
					<th>Inkoop</th>
					<th>Verkoop</th>
					<th>Voorraad</th>
					<th>Acties</th>
				 </tr>";

		foreach($lijst as $row){
			$txt .= "<tr>";
			$txt .= "<td>" . $row["artOmschrijving"] . "</td>";
			$txt .= "<td>" . $row["artInkoop"] . "</td>";
			$txt .= "<td>" . $row["artVerkoop"] . "</td>";
			$txt .= "<td>" . $row["artVoorraad"] . "</td>";

			$txt .= "<td>";
			$txt .= "<a href='update.php?id=" . $row['artId'] . "'>Wijzig</a> | ";
			$txt .= "<a href='delete.php?id=" . $row['artId'] . "' onclick='return confirm(\"Weet u het zeker?\")'>Verwijderen</a>";
			$txt .= "</td>";

			$txt .= "</tr>";
		}

		$txt .= "</table>";
		echo $txt;
	}

	// =========================
	// DELETE
	// =========================
	public function deleteArtikel(int $id) : bool {
		try {
			$sql = "DELETE FROM " . $this->table_name . " WHERE artId = :id";
			$stmt = self::$conn->prepare($sql);
			return $stmt->execute(['id' => $id]);
		} catch (PDOException $e) {
			error_log("Fout bij deleteArtikel: " . $e->getMessage());
			return false;
		}
	}

	// =========================
	// UPDATE
	// =========================
	public function updateArtikel($row) : bool {
		try {
			$sql = "UPDATE " . $this->table_name . " 
					SET artOmschrijving = :omschrijving,
						artInkoop = :inkoop,
						artVerkoop = :verkoop,
						artVoorraad = :voorraad
					WHERE artId = :id";

			$stmt = self::$conn->prepare($sql);

			return $stmt->execute([
				'id' => $row['artId'],
				'omschrijving' => $row['artOmschrijving'],
				'inkoop' => $row['artInkoop'],
				'verkoop' => $row['artVerkoop'],
				'voorraad' => $row['artVoorraad']
			]);
		} catch (PDOException $e) {
			error_log("Fout bij updateArtikel: " . $e->getMessage());
			return false;
		}
	}

	// =========================
	// INSERT
	// =========================
	public function insertArtikel($row) : bool {
		try {
			$sql = "INSERT INTO " . $this->table_name . " 
					(artOmschrijving, artInkoop, artVerkoop, artVoorraad) 
					VALUES 
					(:omschrijving, :inkoop, :verkoop, :voorraad)";

			$stmt = self::$conn->prepare($sql);

			return $stmt->execute([
				'omschrijving' => $row['artOmschrijving'],
				'inkoop' => $row['artInkoop'],
				'verkoop' => $row['artVerkoop'],
				'voorraad' => $row['artVoorraad']
			]);
		} catch (PDOException $e) {
			error_log("Fout bij insertArtikel: " . $e->getMessage());
			return false;
		}
	}
}
?>
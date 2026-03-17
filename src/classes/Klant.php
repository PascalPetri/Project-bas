<?php
// auteur: studentnaam
// functie: definitie class Klant
namespace Bas\classes;

use Bas\classes\Database;
use Bas\classes\TableHelper;
use PDO;
use PDOException;

class Klant extends Database{
	public $klantId;
	public $klantemail = null;
	public $klantnaam;
	public $klantwoonplaats;
	private $table_name = "klant";	// Kleine letters, zoals in database

	// Methods
	
	/**
	 * Summary of crudKlant
	 * @return void
	 */
	public function crudKlant() : void {
		// Haal alle klant op uit de database mbv de method getKlant()
		$lijst = $this->getKlanten();

		// Print een HTML tabel van de lijst	
		$this->showTable($lijst);
	}

	/**
	 * Summary of getKlanten - Haalt ALLE klanten uit database
	 * @return array
	 */
	public function getKlanten() : array {
		try {
			// Echte database query
			$sql = "SELECT * FROM " . $this->table_name;
			$stmt = self::$conn->query($sql);
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			error_log("Fout bij getKlanten: " . $e->getMessage());
			return []; // Lege array bij fout
		}
	}

	/**
	 * Summary of getKlantById - Voor update.php
	 * @param int $id
	 * @return array|false
	 */
	public function getKlantById($id) {
		try {
			$query = "SELECT * FROM " . $this->table_name . " WHERE klantId = :id";
			$stmt = self::$conn->prepare($query);
			$stmt->execute(['id' => $id]);
			return $stmt->fetch(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			error_log("Fout bij getKlantById: " . $e->getMessage());
			return false;
		}
	}

	/**
	 * Summary of getKlant - Haalt 1 specifieke klant uit database
	 * @param int $klantId
	 * @return array
	 */
	public function getKlant(int $klantId) : array {
		try {
			$sql = "SELECT * FROM " . $this->table_name . " WHERE klantId = :klantId";
			$stmt = self::$conn->prepare($sql);
			$stmt->execute([':klantId' => $klantId]);
			$result = $stmt->fetch(PDO::FETCH_ASSOC);
			return $result ? $result : [];
		} catch (PDOException $e) {
			error_log("Fout bij getKlant: " . $e->getMessage());
			return [];
		}
	}
	
	/**
	 * Summary of searchKlant - Voor zoekfunctie in read.php
	 * @param string $zoekterm
	 * @return array
	 */
	public function searchKlant($zoekterm) : array {
		try {
			$sql = "SELECT * FROM " . $this->table_name . " WHERE klantNaam LIKE :zoekterm";
			$stmt = self::$conn->prepare($sql);
			$stmt->execute([':zoekterm' => '%' . $zoekterm . '%']);
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			error_log("Fout bij searchKlant: " . $e->getMessage());
			return [];
		}
	}
	
	public function dropDownKlant($row_selected = -1){
	
		// Haal alle klanten op uit de database mbv de method getKlanten()
		$lijst = $this->getKlanten();
		
		echo "<label for='Klant'>Choose a klant:</label>";
		echo "<select name='klantId'>";
		foreach ($lijst as $row){
			$selected = ($row_selected == $row["klantId"]) ? "selected='selected'" : "";
			echo "<option value='" . $row['klantId'] . "' " . $selected . "> " . $row['klantNaam'] . " " . $row['klantEmail'] . "</option>\n";
		}
		echo "</select>";
	}

	/**
	 * Summary of showTable - AANGEPAST met LINKS in plaats van formulieren
	 * @param mixed $lijst
	 * @return void
	 */
	public function showTable($lijst) : void {

		if (empty($lijst)) {
			echo "<p>Geen klanten gevonden in de database.</p>";
			return;
		}

		$txt = "<table>";

		// Voeg de kolomnamen boven de tabel
		$txt .= TableHelper::getTableHeader($lijst[0]);

		foreach($lijst as $row){
			$txt .= "<tr>";
			$txt .=  "<td>" . $row["klantId"] . "</td>";
			$txt .=  "<td>" . $row["klantNaam"] . "</td>";
			$txt .=  "<td>" . $row["klantEmail"] . "</td>";
			$txt .=  "<td>" . ($row["klantAdres"] ?? '') . "</td>";
			$txt .=  "<td>" . ($row["klantPostcode"] ?? '') . "</td>";
			$txt .=  "<td>" . ($row["klantWoonplaats"] ?? '') . "</td>";
			
			// Actie kolom met LINKS (zelfde als zoekresultaten)
			$txt .= "<td>";
			$txt .= "<a href='update.php?id=" . $row['klantId'] . "' class='btn-edit'>Wijzig</a> | ";
			$txt .= "<a href='delete.php?id=" . $row['klantId'] . "' class='btn-delete' onclick='return confirm(\"Weet u het zeker?\")'>Verwijderen</a>";
			$txt .= "</td>";    
			
			$txt .= "</tr>";
		}
		$txt .= "</table>";
		echo $txt;
	}

	// Delete klant
	/**
	 * Summary of deleteKlant
	 * @param int $klantId
	 * @return bool
	 */
	public function deleteKlant(int $klantId) : bool {
		try {
			$sql = "DELETE FROM " . $this->table_name . " WHERE klantId = :klantId";
			$stmt = self::$conn->prepare($sql);
			return $stmt->execute([':klantId' => $klantId]);
		} catch (PDOException $e) {
			error_log("Fout bij deleteKlant: " . $e->getMessage());
			return false;
		}
	}

	/**
	 * Summary of updateKlant
	 * @param array $row
	 * @return bool
	 */
	public function updateKlant($row) : bool{
		try {
			$sql = "UPDATE " . $this->table_name . " 
					SET klantNaam = :klantNaam, 
						klantEmail = :klantEmail,
						klantAdres = :klantAdres,
						klantPostcode = :klantPostcode,
						klantWoonplaats = :klantWoonplaats
					WHERE klantId = :klantId";
			
			$stmt = self::$conn->prepare($sql);
			return $stmt->execute([
				':klantId' => $row['klantId'],
				':klantNaam' => $row['klantNaam'],
				':klantEmail' => $row['klantEmail'],
				':klantAdres' => $row['klantAdres'] ?? null,
				':klantPostcode' => $row['klantPostcode'] ?? null,
				':klantWoonplaats' => $row['klantWoonplaats'] ?? null
			]);
		} catch (PDOException $e) {
			error_log("Fout bij updateKlant: " . $e->getMessage());
			return false;
		}
	}
	
	
	/**
	 * Summary of BepMaxKlantId
	 * @return int
	 */
	private function BepMaxKlantId() : int {
		
		try {
			// Bepaal uniek nummer
			$sql = "SELECT MAX(klantId) FROM " . $this->table_name;
			$result = self::$conn->query($sql);
			$maxId = $result->fetchColumn();
			return ($maxId !== false && $maxId !== null) ? (int)$maxId + 1 : 1;
		} catch (PDOException $e) {
			error_log("Fout bij BepMaxKlantId: " . $e->getMessage());
			return 1;
		}
	}
	
	
	/**
	 * Summary of insertKlant
	 * @param array $row
	 * @return bool
	 */
	public function insertKlant($row) : bool {
		
		try {
			// Bepaal een unieke klantId
			$klantId = $this->BepMaxKlantId();

			// query met alle velden
			$sql = "INSERT INTO " . $this->table_name . " 
					(klantId, klantNaam, klantEmail, klantAdres, klantPostcode, klantWoonplaats) 
					VALUES 
					(:klantId, :klantNaam, :klantEmail, :klantAdres, :klantPostcode, :klantWoonplaats)";
			
			// Prepare
			$stmt = self::$conn->prepare($sql);
			
			// Execute
			return $stmt->execute([
				':klantId' => $klantId,
				':klantNaam' => $row['klantNaam'],
				':klantEmail' => $row['klantEmail'],
				':klantAdres' => $row['klantAdres'] ?? null,
				':klantPostcode' => $row['klantPostcode'] ?? null,
				':klantWoonplaats' => $row['klantWoonplaats'] ?? null
			]);
			
		} catch (PDOException $e) {
			// Log de fout
			error_log("Fout bij insertKlant: " . $e->getMessage());
			return false;
		}
	}
}
?>
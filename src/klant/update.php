<?php
require '../../vendor/autoload.php';
use Bas\classes\Klant;

$klant = new Klant();

// Check of ID is meegegeven
if(!isset($_GET['id'])) {
    header("Location: read.php");
    exit();
}

$id = $_GET['id'];

// Huidige data ophalen
$data = $klant->getKlantById($id);

// Als klant niet bestaat, terug naar read.php
if(!$data) {
    header("Location: read.php");
    exit();
}

// Form submit
if(isset($_POST['update'])){
    
    // ID toevoegen aan de array
    $klantgegevens = [
        'klantId' => $id,  // ID toevoegen!
        'klantNaam' => $_POST['klantnaam'],
        'klantEmail' => $_POST['klantemail'],
        'klantAdres' => $_POST['klantadres'],
        'klantPostcode' => $_POST['klantpostcode'],
        'klantWoonplaats' => $_POST['klantwoonplaats']
    ];

    if($klant->updateKlant($klantgegevens)){  // Alleen $klantgegevens doorgeven
        header("Location: read.php");
        exit();
    } else {
        $error = "Fout bij bijwerken";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klant Bewerken</title>
    <link rel="stylesheet" href="../CSS/update.css">  <!-- Verander naar update.css -->
</head>
<body>

<h1>Klant Bewerken</h1>

<?php if(isset($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <label>Klantnaam :</label>
    <input type="text" name="klantnaam" value="<?= htmlspecialchars($data['klantNaam']) ?>" required><br>
    
    <label>Klantemail :</label>
    <input type="email" name="klantemail" value="<?= htmlspecialchars($data['klantEmail']) ?>" required><br>
    
    <label>Klantadres :</label>
    <input type="text" name="klantadres" value="<?= htmlspecialchars($data['klantAdres'] ?? '') ?>"><br>
    
    <label>Postcode :</label>
    <input type="text" name="klantpostcode" value="<?= htmlspecialchars($data['klantPostcode'] ?? '') ?>" maxlength="6"><br>
    
    <label>Woonplaats :</label>
    <input type="text" name="klantwoonplaats" value="<?= htmlspecialchars($data['klantWoonplaats'] ?? '') ?>"><br>

   <div class="button-group">
    <input type="submit" name="update" value="Opslaan">
    <a href="read.php" class="btn-cancel">Annuleren</a>
</div>
</form>

</body>
</html>
<?php
// auteur: Pascal Petri 
// functie: insert class Klant

// Autoloader classes via composer
require '../../vendor/autoload.php';
use Bas\classes\Klant;

// Start sessie voor meldingen
session_start();

// Maak een verbinding met de database
$klant = new Klant();

// Controleren of op insert is geklikt
if(isset($_POST["insert"]) && $_POST["insert"] == "Toevoegen"){
    
    // Verzamel alle formuliergegevens
    $klantgegevens = [
        'klantNaam' => $_POST['klantnaam'],
        'klantEmail' => $_POST['klantemail'],
        'klantAdres' => $_POST['klantadres'],
        'klantPostcode' => $_POST['klantpostcode'],
        'klantWoonplaats' => $_POST['klantwoonplaats']
    ];
    
    // Probeer de klant in te voegen
    if($klant->insertKlant($klantgegevens)) {
        $_SESSION['melding'] = "Klant succesvol toegevoegd!";
        header("Location: read.php");
        exit();
    } else {
        $error = "Er is een fout opgetreden bij het toevoegen van de klant.";
    }
} 

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud</title>
    <link rel="stylesheet" href="../CSS/insert.css">
</head>
<body>

    <h1>Nieuwe klant toevoegen</h1>
    
    <?php if(isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <label for="klantnaam">Klantnaam :</label>
        <input type="text" id="klantnaam" name="klantnaam" required/>
        
        <label for="klantemail">Klantemail :</label>
        <input type="email" id="klantemail" name="klantemail" required/>
        
        <label for="klantadres">Klantadres :</label>
        <input type="text" id="klantadres" name="klantadres"/>
        
        <label for="klantpostcode">Postcode :</label>
        <input type="text" id="klantpostcode" name="klantpostcode" maxlength="6"/>
        
        <label for="klantwoonplaats">Woonplaats :</label>
        <input type="text" id="klantwoonplaats" name="klantwoonplaats"/>
        
        <div class="button-group">
            <input type="submit" name="insert" value="Toevoegen">
            <a href="read.php">Terug</a>
        </div>
    </form>

</body>
</html>
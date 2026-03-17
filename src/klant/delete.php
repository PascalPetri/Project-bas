<?php 
require '../../vendor/autoload.php';
use Bas\classes\Klant;

if(isset($_GET["id"])){
    $klant = new Klant();
    
    // Delete de klant met het opgegeven ID
    if($klant->deleteKlant($_GET["id"])) {
        echo '<script>alert("Klant verwijderd")</script>';
    } else {
        echo '<script>alert("Fout bij verwijderen")</script>';
    }
    
    echo "<script> location.replace('read.php'); </script>";
} else {
    // Geen ID opgegeven, terug naar read.php
    header("Location: read.php");
    exit();
}
?>
<?php
require '../../vendor/autoload.php';
use Bas\classes\Artikel;

if(isset($_GET['id'])){

    $artikel = new Artikel();
    $artikel->deleteArtikel($_GET['id']);

    echo '<script>alert("Artikel verwijderd")</script>';
    echo "<script> location.replace('read.php'); </script>";
}

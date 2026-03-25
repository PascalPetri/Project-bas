<?php
// tests/ArtikelTest.php

use PHPUnit\Framework\TestCase;
use Bas\classes\Artikel;

require_once __DIR__ . '/../vendor/autoload.php';

class ArtikelTest extends TestCase
{
    private $artikel;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->artikel = new Artikel();
    }
    
    // Test 1: Haal alle artikelen op
    public function testGetArtikelen()
    {
        $result = $this->artikel->getArtikelen();
        $this->assertIsArray($result, 'getArtikelen moet een array teruggeven');
    }
    
    // Test 2: Voeg een nieuw artikel toe
    public function testInsertArtikel()
    {
        $testData = [
            'artOmschrijving' => 'Test Artikel ' . rand(1, 1000),
            'artInkoop' => 10.50,
            'artVerkoop' => 15.75,
            'artVoorraad' => 100
        ];
        
        $result = $this->artikel->insertArtikel($testData);
        $this->assertTrue($result, 'Insert moet true teruggeven');
    }
    
    // Test 3: Haal een specifiek artikel op
    public function testGetArtikelById()
    {
        // Eerst een artikel toevoegen
        $testData = [
            'artOmschrijving' => 'Test Artikel ID',
            'artInkoop' => 20.00,
            'artVerkoop' => 30.00,
            'artVoorraad' => 50
        ];
        
        $this->artikel->insertArtikel($testData);
        
        // Haal de laatste artikel ID op
        $artikelen = $this->artikel->getArtikelen();
        $laatsteArtikel = end($artikelen);
        $id = $laatsteArtikel['artId'];
        
        // Test getArtikelById
        $result = $this->artikel->getArtikelById($id);
        $this->assertIsArray($result, 'getArtikelById moet een array teruggeven');
        $this->assertEquals($testData['artOmschrijving'], $result['artOmschrijving']);
    }
    
    // Test 4: Update een artikel
    public function testUpdateArtikel()
    {
        // Eerst een artikel toevoegen
        $testData = [
            'artOmschrijving' => 'Update Test',
            'artInkoop' => 25.00,
            'artVerkoop' => 35.00,
            'artVoorraad' => 75
        ];
        
        $this->artikel->insertArtikel($testData);
        
        // Haal de laatste artikel ID op
        $artikelen = $this->artikel->getArtikelen();
        $laatsteArtikel = end($artikelen);
        $id = $laatsteArtikel['artId'];
        
        // Update het artikel
        $updateData = [
            'artId' => $id,
            'artOmschrijving' => 'Geupdate Artikel',
            'artInkoop' => 28.00,
            'artVerkoop' => 38.00,
            'artVoorraad' => 80
        ];
        
        $result = $this->artikel->updateArtikel($updateData);
        $this->assertTrue($result, 'Update moet true teruggeven');
        
        // Controleer of de update is gelukt
        $updatedArtikel = $this->artikel->getArtikelById($id);
        $this->assertEquals('Geupdate Artikel', $updatedArtikel['artOmschrijving']);
    }
    
    // Test 5: Verwijder een artikel
    public function testDeleteArtikel()
    {
        // Eerst een artikel toevoegen
        $testData = [
            'artOmschrijving' => 'Delete Test',
            'artInkoop' => 5.00,
            'artVerkoop' => 10.00,
            'artVoorraad' => 10
        ];
        
        $this->artikel->insertArtikel($testData);
        
        // Haal de laatste artikel ID op
        $artikelen = $this->artikel->getArtikelen();
        $laatsteArtikel = end($artikelen);
        $id = $laatsteArtikel['artId'];
        
        // Verwijder het artikel
        $result = $this->artikel->deleteArtikel($id);
        $this->assertTrue($result, 'Delete moet true teruggeven');
        
        // Controleer of het artikel echt verwijderd is
        $deletedArtikel = $this->artikel->getArtikelById($id);
        $this->assertEmpty($deletedArtikel, 'Artikel zou verwijderd moeten zijn');
    }
}
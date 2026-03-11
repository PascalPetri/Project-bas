<?php
// tests/KlantTest.php

use PHPUnit\Framework\TestCase;
use Bas\classes\Klant;

require_once __DIR__ . '/../vendor/autoload.php';

class KlantTest extends TestCase
{
    private $klant;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->klant = new Klant();
    }
    
    public function testGetKlanten()
    {
        $result = $this->klant->getKlanten();
        $this->assertIsArray($result, 'getKlanten moet een array teruggeven');
    }
    
    public function testInsertKlant()
    {
        $testData = [
            'klantNaam' => 'Test Klant ' . rand(1, 1000),
            'klantEmail' => 'test' . rand(1, 1000) . '@example.com',
            'klantAdres' => 'Teststraat 123',
            'klantPostcode' => '1234AB',
            'klantWoonplaats' => 'Teststad'
        ];
        
        $result = $this->klant->insertKlant($testData);
        $this->assertTrue($result, 'Insert moet true teruggeven');
    }
    
    public function testGetKlant()
    {
        // Test of getKlant een array retourneert voor ID 1
        $result = $this->klant->getKlant(1);
        $this->assertIsArray($result, 'getKlant moet een array teruggeven');
    }
}
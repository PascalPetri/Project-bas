<?php
// auteur: studentnaam
// functie: CRUD test voor Klant class

use PHPUnit\Framework\TestCase;
use Bas\classes\Klant;

class KlantCrudTest extends TestCase
{
    private $klant;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->klant = new Klant();
    }
    
    public function testCreateKlant()
    {
        $testData = [
            'klantNaam' => 'Test Klant',
            'klantEmail' => 'test_' . time() . '@example.com',
            'klantAdres' => 'Teststraat 123',
            'klantPostcode' => '1234AB',
            'klantWoonplaats' => 'Teststad'
        ];
        
        $result = $this->klant->insertKlant($testData);
        $this->assertTrue($result);
        
        // Haal het ID op van de toegevoegde klant
        $klanten = $this->klant->getKlanten();
        foreach ($klanten as $klant) {
            if ($klant['klantEmail'] === $testData['klantEmail']) {
                $klantId = $klant['klantId'];
                break;
            }
        }
        
        $this->assertNotNull($klantId ?? null);
        
        // Return het ID voor de volgende test
        return $klantId;
    }
    
    /**
     * @depends testCreateKlant
     */
    public function testReadKlant($klantId)
    {
        $this->assertNotNull($klantId);
        
        $klant = $this->klant->getKlant($klantId);
        
        $this->assertIsArray($klant);
        $this->assertEquals($klantId, $klant['klantId']);
        
        return $klantId;
    }
    
    /**
     * @depends testReadKlant
     */
    public function testUpdateKlant($klantId)
    {
        $this->assertNotNull($klantId);
        
        $updateData = [
            'klantId' => $klantId,
            'klantNaam' => 'Bijgewerkte Klant',
            'klantEmail' => 'updated_' . time() . '@example.com',
            'klantAdres' => 'Nieuw Adres 456',
            'klantPostcode' => '5678CD',
            'klantWoonplaats' => 'Nieuwe Stad'
        ];
        
        $result = $this->klant->updateKlant($updateData);
        $this->assertTrue($result);
        
        return $klantId;
    }
    
    /**
     * @depends testUpdateKlant
     */
    public function testDeleteKlant($klantId)
    {
        $this->assertNotNull($klantId);
        
        $result = $this->klant->deleteKlant($klantId);
        $this->assertTrue($result);
    }
}
?>
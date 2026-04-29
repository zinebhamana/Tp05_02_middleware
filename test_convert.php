<?php
/**
 * Test simple du service de conversion
 * À exécuter directement pour vérifier que le service fonctionne
 */

$service_url = "http://localhost/convert_service.php";

try {
    $client = new SoapClient(null, array(
        'location' => $service_url,
        'uri' => 'urn:ConvertService',
        'trace' => true
    ));
    
    echo "<h2>Test du service de conversion SOAP</h2>";
    
    // Test 1: Celsius -> Fahrenheit
    $result = $client->celsiusToFahrenheit(25);
    echo "<p>25°C = " . round($result, 2) . "°F</p>";
    
    // Test 2: Fahrenheit -> Celsius
    $result = $client->fahrenheitToCelsius(77);
    echo "<p>77°F = " . round($result, 2) . "°C</p>";
    
    
    // Test 5: Liste des conversions
    $result = $client->getAvailableConversions();
    echo "<pre>";
    print_r($result);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage();
}
?>
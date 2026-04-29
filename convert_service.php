<?php
/**
 * Service SOAP Simple - Convertisseur d'Unités
 * TP N°5/2 - Service local supplémentaire
 */

ini_set('soap.wsdl_cache_enabled', 0);
ini_set('display_errors', 1);
error_reporting(E_ALL);

/**
 * Classe ConvertService
 * Service de conversion d'unités
 */
class ConvertService {
    
    /**
     * Convertir Celsius en Fahrenheit
     * @param float $celsius Température en Celsius
     * @return float Température en Fahrenheit
     */
    public function celsiusToFahrenheit($celsius) {
        return ($celsius * 9/5) + 32;
    }
    
    /**
     * Convertir Fahrenheit en Celsius
     * @param float $fahrenheit Température en Fahrenheit
     * @return float Température en Celsius
     */
    public function fahrenheitToCelsius($fahrenheit) {
        return ($fahrenheit - 32) * 5/9;
    }
    
    /**
     * Convertir Kilomètres en Miles
     * @param float $km Distance en kilomètres
     * @return float Distance en miles
     */
    public function kmToMiles($km) {
        return $km * 0.621371;
    }
    
    /**
     * Convertir Miles en Kilomètres
     * @param float $miles Distance en miles
     * @return float Distance en kilomètres
     */
    public function milesToKm($miles) {
        return $miles / 0.621371;
    }
    
    /**
     * Convertir Kilogrammes en Livres
     * @param float $kg Poids en kilogrammes
     * @return float Poids en livres
     */
    public function kgToPounds($kg) {
        return $kg * 2.20462;
    }
    
    /**
     * Convertir Livres en Kilogrammes
     * @param float $pounds Poids en livres
     * @return float Poids en kilogrammes
     */
    public function poundsToKg($pounds) {
        return $pounds / 2.20462;
    }
    
    /**
     * Obtenir la liste des conversions disponibles
     * @return array Liste des conversions
     */
    public function getAvailableConversions() {
        return array(
            'températures' => array(
                'Celsius -> Fahrenheit',
                'Fahrenheit -> Celsius'
            )
        );
    }
}

// Création du serveur SOAP (mode sans WSDL, plus simple)
try {
    $server = new SoapServer(null, array(
        'uri' => 'urn:ConvertService',
        'soap_version' => SOAP_1_2
    ));
    
    $server->setClass('ConvertService');
    $server->handle();
    
} catch (SoapFault $e) {
    echo "Erreur SOAP: " . $e->getMessage();
}
?>
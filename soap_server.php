<?php
/**
 * Serveur SOAP - DateServer
 */

ini_set('soap.wsdl_cache_enabled', 0);
ini_set('display_errors', 1);
error_reporting(E_ALL);

class DateServer {
    
    /**
     * Retourne la date et les informations du serveur
     * @return array (sera converti en objet par SOAP)
     */
    public function retourDate() {
        $serveur = $_SERVER['SERVER_SIGNATURE'] ?? $_SERVER['SERVER_SOFTWARE'] ?? 'Serveur inconnu';
        $date = date("d/m/Y");
        $heure = date("H:i:s");
        
        // Le tableau associatif sera automatiquement converti en objet par SOAP
        return array(
            'serveur' => $serveur,
            'date' => $date,
            'heure' => $heure,
            'message' => 'Bienvenue sur mon service SOAP!'
        );
    }
    
    public function getDateSeule() {
        return date("d/m/Y");
    }
    
    public function getHeure() {
        return date("H:i:s");
    }
    
    public function getDateTimeComplete() {
        return date("d/m/Y H:i:s");
    }
    
    public function direBonjour($nom) {
        return "Bonjour " . htmlspecialchars($nom) . "! Bienvenue sur mon service SOAP.";
    }
}

// Vérifier si le fichier WSDL existe
if (file_exists('date.wsdl')) {
    $server = new SoapServer('date.wsdl', array(
        'soap_version' => SOAP_1_2
    ));
} else {
    // Mode sans WSDL (fallback)
    $server = new SoapServer(null, array(
        'uri' => 'urn:DateServer',
        'soap_version' => SOAP_1_2
    ));
}

$server->setClass('DateServer');
$server->handle();
?>
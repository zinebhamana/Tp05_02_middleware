<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Client SOAP - Test du serveur DateServer</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #667eea;
            text-align: center;
        }
        h2 {
            color: #764ba2;
            border-left: 5px solid #667eea;
            padding-left: 15px;
        }
        .result {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
            font-family: monospace;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin: 5px;
        }
        input {
            padding: 10px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            width: 200px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🧪 Client de test - Serveur SOAP DateServer</h1>
            
            <?php
            // URL du serveur SOAP (avec WSDL)
            $wsdl = "http://localhost/date.wsdl";
            
            // Désactiver le cache WSDL pour le développement
            ini_set('soap.wsdl_cache_enabled', 0);
            
            try {
                // Création du client SOAP
                $client = new SoapClient($wsdl, array(
                    'trace' => true,
                    'exceptions' => true,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ));
                
                echo "<h2>📋 Méthodes disponibles :</h2>";
                echo "<div class='result'>";
                $functions = $client->__getFunctions();
                foreach ($functions as $func) {
                    echo htmlspecialchars($func) . "<br>";
                }
                echo "</div>";
                
                // Test 1: retourDate() - Utilisation de la notation objet ->
                echo "<h2>📅 Test 1: retourDate()</h2>";
                $result = $client->retourDate();
                echo "<div class='result'>";
                // ⚠️ IMPORTANT: utiliser -> et non pas []
                echo "<strong>Serveur:</strong> " . $result->serveur . "<br>";
                echo "<strong>Date:</strong> " . $result->date . "<br>";
                echo "<strong>Heure:</strong> " . $result->heure . "<br>";
                echo "<strong>Message:</strong> " . $result->message . "<br>";
                echo "</div>";
                
                // Test 2: getDateSeule()
                echo "<h2>📅 Test 2: getDateSeule()</h2>";
                $result = $client->getDateSeule();
                echo "<div class='result'>Date: <span class='success'>" . $result . "</span></div>";
                
                // Test 3: getHeure()
                echo "<h2>⏰ Test 3: getHeure()</h2>";
                $result = $client->getHeure();
                echo "<div class='result'>Heure: <span class='success'>" . $result . "</span></div>";
                
                // Test 4: getDateTimeComplete()
                echo "<h2>📅⏰ Test 4: getDateTimeComplete()</h2>";
                $result = $client->getDateTimeComplete();
                echo "<div class='result'>Date et heure: <span class='success'>" . $result . "</span></div>";
                
                // Test 5: direBonjour() avec formulaire
                echo "<h2>👋 Test 5: direBonjour()</h2>";
                
                if (isset($_POST['nom']) && !empty($_POST['nom'])) {
                    $nom = $_POST['nom'];
                    $result = $client->direBonjour($nom);
                    echo "<div class='result'><span class='success'>" . $result . "</span></div>";
                }
                ?>
                
                <form method="post" style="margin-top: 10px;">
                    <input type="text" name="nom" placeholder="Entrez votre nom" required>
                    <button type="submit">Dire Bonjour</button>
                </form>
                
                <?php
                // Afficher la dernière requête pour débogage
                echo "<h2>🐛 Débogage</h2>";
                echo "<details>";
                echo "<summary>Voir la dernière requête SOAP</summary>";
                echo "<div class='result'><pre>" . htmlspecialchars($client->__getLastRequest()) . "</pre></div>";
                echo "</details>";
                
            } catch (SoapFault $e) {
                echo "<div class='error'>";
                echo "<strong>❌ Erreur SOAP:</strong> " . $e->getMessage();
                echo "</div>";
            } catch (Exception $e) {
                echo "<div class='error'>";
                echo "<strong>❌ Erreur générale:</strong> " . $e->getMessage();
                echo "</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP N°5/2 - Client SOAP Calculator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        .header .subtitle {
            color: #666;
            font-size: 1.1em;
            border-top: 2px solid #667eea;
            display: inline-block;
            padding-top: 10px;
        }

        .badge {
            display: inline-block;
            background: #667eea;
            color: white;
            border-radius: 20px;
            padding: 5px 15px;
            font-size: 0.85em;
            margin-top: 10px;
        }

        .status {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #28a745;
            margin-right: 8px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
            100% { opacity: 1; transform: scale(1); }
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .card h2 {
            color: #764ba2;
            border-left: 5px solid #667eea;
            padding-left: 15px;
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        /* Formulaire - 4 opérations en grille */
        .operations-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .operation-form {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e9ecef;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .operation-form:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .operation-title {
            font-size: 1.4em;
            font-weight: bold;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .operation-title .icon {
            font-size: 1.5em;
        }

        .operation-title .add { color: #28a745; }
        .operation-title .subtract { color: #dc3545; }
        .operation-title .multiply { color: #17a2b8; }
        .operation-title .divide { color: #ffc107; }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        button:hover {
            transform: scale(1.02);
            opacity: 0.95;
        }

        .result {
            margin-top: 15px;
            padding: 12px;
            background: white;
            border-radius: 8px;
            text-align: center;
            font-size: 1.1em;
            border-left: 4px solid #667eea;
        }

        .result-value {
            font-size: 1.8em;
            font-weight: bold;
            color: #667eea;
            margin-top: 5px;
        }

        /* Section des fonctions */
        .functions-list {
            background: #2d3748;
            color: #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }

        .functions-list pre {
            margin: 0;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        /* Section débogage */
        .debug-section {
            background: #1a1a2e;
            color: #eee;
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
        }

        .debug-section pre {
            background: #16213e;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 0.85em;
            margin-top: 10px;
            border-left: 3px solid #667eea;
        }

        .toggle-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9em;
            margin-bottom: 10px;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .footer {
            text-align: center;
            color: white;
            margin-top: 30px;
            padding: 20px;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .operations-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <span class="status"></span>
                🌐 Client SOAP - Web Service Calculator
            </h1>
            <div class="subtitle">Consommation d'un Web Service avec PHP - Formulaire interactif</div>
            <div class="badge">SOAP Protocol | PHP Client | Entrez vos propres nombres</div>
        </div>

        <?php
        // Activer l'affichage des erreurs
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        
        // URL du WSDL
        $wsdl = "http://www.dneonline.com/calculator.asmx?wsdl";
        
        // Variables pour stocker les résultats
        $add_result = $subtract_result = $multiply_result = $divide_result = null;
        $add_a = $add_b = $sub_a = $sub_b = $mul_a = $mul_b = $div_a = $div_b = '';
        $error = null;
        
        try {
            $service = new SoapClient($wsdl, array(
                'trace' => true,
                'exceptions' => true
            ));
            
            // Traitement de l'addition
            if (isset($_POST['add_submit'])) {
                $add_a = $_POST['add_a'] ?? 0;
                $add_b = $_POST['add_b'] ?? 0;
                $param = new stdClass();
                $param->intA = (int)$add_a;
                $param->intB = (int)$add_b;
                $result = $service->Add($param);
                $add_result = $result->AddResult;
            }
            
            // Traitement de la soustraction
            if (isset($_POST['subtract_submit'])) {
                $sub_a = $_POST['sub_a'] ?? 0;
                $sub_b = $_POST['sub_b'] ?? 0;
                $param = new stdClass();
                $param->intA = (int)$sub_a;
                $param->intB = (int)$sub_b;
                $result = $service->Subtract($param);
                $subtract_result = $result->SubtractResult;
            }
            
            // Traitement de la multiplication
            if (isset($_POST['multiply_submit'])) {
                $mul_a = $_POST['mul_a'] ?? 0;
                $mul_b = $_POST['mul_b'] ?? 0;
                $param = new stdClass();
                $param->intA = (int)$mul_a;
                $param->intB = (int)$mul_b;
                $result = $service->Multiply($param);
                $multiply_result = $result->MultiplyResult;
            }
            
            // Traitement de la division
            if (isset($_POST['divide_submit'])) {
                $div_a = $_POST['div_a'] ?? 0;
                $div_b = $_POST['div_b'] ?? 0;
                if ((int)$div_b == 0) {
                    $divide_result = "Erreur: Division par zéro!";
                } else {
                    $param = new stdClass();
                    $param->intA = (int)$div_a;
                    $param->intB = (int)$div_b;
                    $result = $service->Divide($param);
                    $divide_result = $result->DivideResult;
                }
            }
            
        } catch (SoapFault $e) {
            $error = $e->getMessage();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
        ?>

        <?php if ($error): ?>
            <div class="error-message">
                <h3>⚠️ Erreur SOAP</h3>
                <p><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php endif; ?>

        <!-- Section des opérations avec formulaires -->
        <div class="card">
            <h2>🧮 Testez les opérations arithmétiques</h2>
            <div class="operations-grid">
                
                <!-- Addition -->
                <form method="post" class="operation-form">
                    <div class="operation-title">
                        <span class="icon">➕</span>
                        <span class="add">Addition</span>
                    </div>
                    <div class="input-group">
                        <label>Nombre A :</label>
                        <input type="number" name="add_a" value="<?php echo htmlspecialchars($add_a); ?>" required placeholder="Entrez un nombre">
                    </div>
                    <div class="input-group">
                        <label>Nombre B :</label>
                        <input type="number" name="add_b" value="<?php echo htmlspecialchars($add_b); ?>" required placeholder="Entrez un nombre">
                    </div>
                    <button type="submit" name="add_submit">Calculer ➕</button>
                    <?php if ($add_result !== null): ?>
                        <div class="result">
                            Résultat :
                            <div class="result-value"><?php echo $add_a; ?> + <?php echo $add_b; ?> = <?php echo $add_result; ?></div>
                        </div>
                    <?php endif; ?>
                </form>

                <!-- Soustraction -->
                <form method="post" class="operation-form">
                    <div class="operation-title">
                        <span class="icon">➖</span>
                        <span class="subtract">Soustraction</span>
                    </div>
                    <div class="input-group">
                        <label>Nombre A :</label>
                        <input type="number" name="sub_a" value="<?php echo htmlspecialchars($sub_a); ?>" required placeholder="Entrez un nombre">
                    </div>
                    <div class="input-group">
                        <label>Nombre B :</label>
                        <input type="number" name="sub_b" value="<?php echo htmlspecialchars($sub_b); ?>" required placeholder="Entrez un nombre">
                    </div>
                    <button type="submit" name="subtract_submit">Calculer ➖</button>
                    <?php if ($subtract_result !== null): ?>
                        <div class="result">
                            Résultat :
                            <div class="result-value"><?php echo $sub_a; ?> - <?php echo $sub_b; ?> = <?php echo $subtract_result; ?></div>
                        </div>
                    <?php endif; ?>
                </form>

                <!-- Multiplication -->
                <form method="post" class="operation-form">
                    <div class="operation-title">
                        <span class="icon">✖️</span>
                        <span class="multiply">Multiplication</span>
                    </div>
                    <div class="input-group">
                        <label>Nombre A :</label>
                        <input type="number" name="mul_a" value="<?php echo htmlspecialchars($mul_a); ?>" required placeholder="Entrez un nombre">
                    </div>
                    <div class="input-group">
                        <label>Nombre B :</label>
                        <input type="number" name="mul_b" value="<?php echo htmlspecialchars($mul_b); ?>" required placeholder="Entrez un nombre">
                    </div>
                    <button type="submit" name="multiply_submit">Calculer ✖️</button>
                    <?php if ($multiply_result !== null): ?>
                        <div class="result">
                            Résultat :
                            <div class="result-value"><?php echo $mul_a; ?> × <?php echo $mul_b; ?> = <?php echo $multiply_result; ?></div>
                        </div>
                    <?php endif; ?>
                </form>

                <!-- Division -->
                <form method="post" class="operation-form">
                    <div class="operation-title">
                        <span class="icon">➗</span>
                        <span class="divide">Division</span>
                    </div>
                    <div class="input-group">
                        <label>Nombre A :</label>
                        <input type="number" name="div_a" value="<?php echo htmlspecialchars($div_a); ?>" required placeholder="Entrez un nombre">
                    </div>
                    <div class="input-group">
                        <label>Nombre B :</label>
                        <input type="number" name="div_b" value="<?php echo htmlspecialchars($div_b); ?>" required placeholder="Entrez un nombre (≠ 0)">
                    </div>
                    <button type="submit" name="divide_submit">Calculer ➗</button>
                    <?php if ($divide_result !== null): ?>
                        <div class="result">
                            Résultat :
                            <div class="result-value">
                                <?php 
                                if (is_numeric($divide_result)) {
                                    echo $div_a . " ÷ " . $div_b . " = " . $divide_result;
                                } else {
                                    echo $divide_result;
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Section des fonctions disponibles -->
        <div class="card">
            <h2>📋 Méthodes disponibles du Web Service</h2>
            <div class="functions-list">
                <pre><?php
                if (!isset($error)) {
                    $functions = $service->__getFunctions();
                    foreach ($functions as $func) {
                        echo htmlspecialchars($func) . "\n";
                    }
                } else {
                    echo "Impossible de récupérer les fonctions - Vérifiez votre connexion au service SOAP";
                }
                ?></pre>
            </div>
        </div>

        <!-- Section débogage -->
        <?php if (isset($service) && !$error): ?>
        <div class="card">
            <h2>🐛 Débogage SOAP</h2>
            <button class="toggle-btn" onclick="toggleDebug()">📄 Afficher/Masquer les détails SOAP</button>
            <div id="debugContent" style="display: none;">
                <div class="debug-section">
                    <h3>📨 Dernière requête SOAP :</h3>
                    <pre><?php echo htmlspecialchars($service->__getLastRequest()); ?></pre>
                </div>
                <div class="debug-section">
                    <h3>📬 Dernière réponse SOAP :</h3>
                    <pre><?php echo htmlspecialchars($service->__getLastResponse()); ?></pre>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="footer">
            <p>TP N°5/2 - Middleware SOAP | PHP SoapClient | Web Service: dneonline.com/calculator</p>
            <p style="font-size: 0.8em;">Entrez vos propres nombres dans chaque formulaire et cliquez sur "Calculer"</p>
        </div>
    </div>

    <script>
        function toggleDebug() {
            var debugContent = document.getElementById('debugContent');
            if (debugContent.style.display === 'none') {
                debugContent.style.display = 'block';
            } else {
                debugContent.style.display = 'none';
            }
        }
    </script>
</body>
</html>
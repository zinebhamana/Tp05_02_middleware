<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Client SOAP - Convertisseur d'Unités</title>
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
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .header h1 {
            color: #667eea;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
        }

        .badge {
            display: inline-block;
            background: #28a745;
            color: white;
            border-radius: 20px;
            padding: 5px 15px;
            font-size: 0.85em;
            margin-top: 10px;
        }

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
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1em;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            width: 100%;
            transition: transform 0.2s;
        }

        button:hover {
            transform: scale(1.02);
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .result-value {
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            margin-top: 5px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .footer {
            text-align: center;
            color: white;
            margin-top: 20px;
            font-size: 0.9em;
        }

        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔄 Convertisseur d'Unités</h1>
            <p>Service SOAP - Conversion de températures</p>
            <div class="badge">Service local | SOAP</div>
        </div>

        <?php
        // URL du service SOAP
        $service_url = "http://localhost/convert_service.php";
        
        $result = null;
        $error = null;
        $selected_conversion = isset($_POST['conversion']) ? $_POST['conversion'] : '';
        $input_value = isset($_POST['value']) ? $_POST['value'] : '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['convert'])) {
            try {
                $client = new SoapClient(null, array(
                    'location' => $service_url,
                    'uri' => 'urn:ConvertService',
                    'trace' => true,
                    'exceptions' => true
                ));
                
                $value = floatval($input_value);
                
                switch ($selected_conversion) {
                    case 'c_to_f':
                        $result = $client->celsiusToFahrenheit($value);
                        $result_text = $value . " °C = " . round($result, 2) . " °F";
                        break;
                    case 'f_to_c':
                        $result = $client->fahrenheitToCelsius($value);
                        $result_text = $value . " °F = " . round($result, 2) . " °C";
                        break;
                    default:
                        $result_text = "Veuillez sélectionner une conversion";
                }
                
            } catch (SoapFault $e) {
                $error = "Erreur SOAP: " . $e->getMessage();
            } catch (Exception $e) {
                $error = "Erreur: " . $e->getMessage();
            }
        }
        ?>

        <?php if ($error): ?>
            <div class="error">
                <strong>❌ Erreur:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>📐 Effectuer une conversion</h2>
            <form method="post">
                <div class="form-group">
                    <label>🔧 Type de conversion :</label>
                    <select name="conversion" required>
                        <option value="">-- Sélectionnez --</option>
                        <optgroup label="🌡️ Températures">
                            <option value="c_to_f" <?php echo $selected_conversion == 'c_to_f' ? 'selected' : ''; ?>>Celsius → Fahrenheit</option>
                            <option value="f_to_c" <?php echo $selected_conversion == 'f_to_c' ? 'selected' : ''; ?>>Fahrenheit → Celsius</option>
                        </optgroup>
                    </select>
                </div>

                <div class="form-group">
                    <label>🔢 Valeur à convertir :</label>
                    <input type="number" step="any" name="value" value="<?php echo htmlspecialchars($input_value); ?>" placeholder="Ex: 25" required>
                </div>

                <button type="submit" name="convert">🔄 Convertir</button>
            </form>

            <?php if (isset($result_text)): ?>
                <div class="result">
                    📊 Résultat :
                    <div class="result-value"><?php echo $result_text; ?></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>📋 Exemples de conversion</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="background: #f8f9fa;">
                    <th style="padding: 10px; text-align: left;">Conversion</th>
                    <th style="padding: 10px; text-align: left;">Valeur</th>
                    <th style="padding: 10px; text-align: left;">Résultat</th>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #eee;">Celsius → Fahrenheit</td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee;">25 °C</td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee;">77 °F</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #eee;">Fahrenheit → Celsius</td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee;">77 °F</td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee;">25 °C</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>TP N°5/2 - Middleware SOAP | Service local: Convertisseur de temperature</p>
        </div>
    </div>
</body>
</html>
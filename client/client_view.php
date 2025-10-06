
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des Clients</title>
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
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        h2 {
            color: #2c3e50;
            font-size: 2.5em;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .add-client {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1em;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
            border: none;
            cursor: pointer;
        }

        .add-client:hover {
            background: linear-gradient(45deg, #45a049, #4CAF50);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
        }

        .clients-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .client {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            border: none;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .client::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
        }

        .client:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .client-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .client-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2em;
            margin-right: 15px;
        }

        .client-name {
            font-size: 1.3em;
            font-weight: bold;
            color: #2c3e50;
        }

        .client-info {
            margin: 12px 0;
            display: flex;
            align-items: center;
            color: #555;
            font-size: 1em;
        }

        .client-info strong {
            color: #2c3e50;
            min-width: 100px;
            display: inline-block;
        }

        .client-info .icon {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .no-clients {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
            font-size: 1.2em;
        }

        .no-clients::before {
            content: '👥';
            font-size: 4em;
            display: block;
            margin-bottom: 20px;
        }

        .stats {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .stats h3 {
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .stats .number {
            font-size: 2.5em;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .clients-grid {
                grid-template-columns: 1fr;
            }
            
            .header-section {
                flex-direction: column;
                gap: 20px;
            }
            
            h2 {
                font-size: 2em;
            }
        }
    </style>
</head>
<<body>
    <div class="container">
        <h2>🏢 Gestion des Clients</h2>
        
        <div class="header-section">
            <?php
            $totalClients = !empty($clients) ? count($clients) : 0;
            ?>
            <div class="stats">
                <h3>Nombre total de clients</h3>
                <div class="number"><?php echo $totalClients; ?></div>
            </div>
            
            <a href="formulaire_clients.php" class="add-client">➕ Ajouter un nouveau client</a>
        </div>

        <div class="clients-grid">
            <?php
            if (!empty($clients)) {
                foreach($clients as $donne) {
                    // Prendre la première lettre du nom pour l'avatar
                    $avatar = !empty($donne['nom']) ? strtoupper(substr($donne['nom'], 0, 1)) : '?';
                    
                    echo '<div class="client">';
                    
                    echo '<div class="client-header">';
                    echo '<div class="client-avatar">' . $avatar . '</div>';
                    echo '<div class="client-name">' . htmlspecialchars($donne['nom']) . '</div>';
                    echo '</div>';
                    
                    echo '<div class="client-info">';
                    echo '<span class="icon">🆔</span>';
                    echo '<strong>Numéro:</strong> ' . htmlspecialchars($donne['numero']);
                    echo '</div>';
                    
                    echo '<div class="client-info">';
                    echo '<span class="icon">📍</span>';
                    echo '<strong>Adresse:</strong> ' . htmlspecialchars($donne['adresse']);
                    echo '</div>';
                    
                    echo '<div class="client-info">';
                    echo '<span class="icon">📞</span>';
                    echo '<strong>Téléphone:</strong> ' . htmlspecialchars($donne['numero_telephone'] ?? 'Non renseigné');
                    echo '</div>';
                    
                    echo '</div>';
                }
            } else {
                echo '<div class="no-clients">';
                echo '<h3>Aucun client trouvé</h3>';
                echo '<p>Commencez par ajouter votre premier client !</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html> 
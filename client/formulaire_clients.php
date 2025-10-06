<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulaire Client</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            color: #2c3e50;
            font-size: 2.2em;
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
            width: 80px;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .message {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            font-weight: 500;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }

        .message.success {
            background: linear-gradient(45deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: linear-gradient(45deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        .form-group .icon {
            margin-right: 8px;
        }

        .form-group input[type="text"] {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e6ed;
            border-radius: 12px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #fff;
            color: #2c3e50;
        }

        .form-group input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .form-group input[type="text"]:hover {
            border-color: #b8c5d1;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 18px;
            border: none;
            border-radius: 12px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: linear-gradient(45deg, #764ba2, #667eea);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            margin-top: 20px;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: rgba(102, 126, 234, 0.1);
            width: 100%;
            justify-content: center;
        }

        .back-link:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }

        .back-link .icon {
            margin-right: 8px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-container {
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            h2 {
                font-size: 1.8em;
            }
            
            .form-group input[type="text"] {
                padding: 12px 15px;
            }
            
            .submit-btn {
                padding: 15px;
                font-size: 1.1em;
            }
        }
    </style>
</head>
<<body>
    <div class="container">
        <?php
        // Traitement du formulaire si soumis
        if ($_POST && isset($_POST['bouton'])) {
            require_once('../connexion.php');
            require_once('client_model.php');
            
            $clientModel = new Client($connect);
            
            $nom = $_POST['nom'];
            $adresse = $_POST['adresse'];
            $numero_tel = $_POST['numero_tel'];
            
            if (!empty($nom) && !empty($adresse) && !empty($numero_tel)) {
                if ($clientModel->insert($nom, $adresse, $numero_tel)) {
                    echo "<div class='message success'>✅ Client ajouté avec succès !</div>";
                } else {
                    echo "<div class='message error'>❌ Erreur lors de l'ajout du client.</div>";
                }
            } else {
                echo "<div class='message error'>⚠️ Veuillez remplir tous les champs.</div>";
            }
        }
        ?>
        
        <h2>👤 Nouveau Client</h2>
        
        <div class="form-container">
            <form id="monform" name="form1" method="post" action="">
                <div class="form-group">
                    <label for="nom">
                        <span class="icon">📝</span>Nom complet
                    </label>
                    <input type="text" id="nom" name="nom" placeholder="Entrez le nom du client" required />
                </div>

                <div class="form-group">
                    <label for="adresse">
                        <span class="icon">📍</span>Adresse
                    </label>
                    <input type="text" id="adresse" name="adresse" placeholder="Entrez l'adresse complète" required />
                </div>

                <div class="form-group">
                    <label for="numero_tel">
                        <span class="icon">📞</span>Numéro de téléphone
                    </label>
                    <input type="text" id="numero_tel" name="numero_tel" placeholder="Ex: 01 23 45 67 89" required />
                </div>

                <button type="submit" name="bouton" class="submit-btn">
                    ➕ Ajouter le client
                </button>
            </form>
        </div>
        
        <a href="client_controller.php" class="back-link">
            <span class="icon">👁️</span>Voir la liste des clients
        </a>
    </div>
</body>
</html>
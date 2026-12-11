<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chargement...</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(to top, #a2c2e1, #f8f9fa);
            font-family: 'Arial', sans-serif;
            overflow: hidden;
        }

        .loading-container {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .spinner-border {
            width: 6rem;
            height: 6rem;
            border-width: 0.8em;
            border-color: #007bff transparent transparent transparent;
            animation: spin 1.5s linear infinite;
        }

        .loading-text {
            margin-top: 30px; /* Augmenter l'espace au-dessus du texte pour éviter les collisions avec le nuage */
            font-size: 1.5rem;
            color: #333;
            font-weight: bold;
            animation: fadeInOut 2s ease-in-out infinite;
        }

        .cloud {
            position: absolute;
            top: 10%; /* Positionner le nuage plus haut pour éviter qu'il n'interfère avec le texte */
            left: 50%;
            width: 200px;
            height: 120px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
            animation: floatCloud 6s ease-in-out infinite;
            transform: translate(-50%, -50%);
        }

        .cloud::before,
        .cloud::after {
            content: '';
            position: absolute;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
        }

        .cloud::before {
            width: 120px;
            height: 80px;
            top: -30px;
            left: 20px;
        }

        .cloud::after {
            width: 150px;
            height: 90px;
            top: -60px;
            left: -70px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInOut {
            0% { opacity: 0; }
            50% { opacity: 1; }
            100% { opacity: 0; }
        }

        @keyframes floatCloud {
            0% { transform: translateX(-20px); }
            50% { transform: translateX(20px); }
            100% { transform: translateX(-20px); }
        }

        .footer {
            position: absolute;
            bottom: 20px;
            width: 100%;
            text-align: center;
            font-size: 0.875rem;
            color: #666;
        }

        @media (max-width: 768px) {
            .spinner-border {
                width: 4rem;
                height: 4rem;
                border-width: 0.6em;
            }

            .loading-text {
                font-size: 1rem;
            }

            .cloud {
                width: 150px;
                height: 100px;
                top: 10%; /* Ajuster la position pour les petits écrans */
            }

            .cloud::before {
                width: 90px;
                height: 60px;
                top: -20px;
            }

            .cloud::after {
                width: 120px;
                height: 70px;
                top: -40px;
                left: -40px;
            }
        }
    </style>
</head>
<body>
    <div class="loading-container">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Chargement...</span>
        </div>
        <div class="loading-text">
            Chargement en cours. Veuillez patienter...
        </div>
        <div class="cloud"></div>
    </div>
        <div class="footer">
            <p>© 2024 Regina Cosmétics</p>
        </div>
    

    <!-- Scripts JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

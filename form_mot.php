<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Style Facebook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .signup-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            width: 100%;
            max-width: 500px;
        }

        .signup-title {
            font-size: 24px;
            color: #1877f2;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1rem;
        }

        .signup-btn {
            background-color: #1877f2;
            color: white;
        }

        .signup-btn:hover {
            background-color: #145dbf;
        }

        .small-text {
            font-size: 0.8rem;
            text-align: center;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h1 class="signup-title">Créer un mot avec signification</h1>
        <form action="instance.php" method="post">
           
            
            <div class="mb-3">
                <label for="email" class="form-label">Mot Greec</label>
                <input type="text" name="mot" class="form-control" require id="email" placeholder="Entrez votre numero de télephone">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Significations</label>
                <input type="text" name="signification" class="form-control" id="password" placeholder="Entrez votre mot de passe">
            </div>
            
           
            <button type="submit" name="btn_save_mot" class="btn btn-primary signup-btn w-100">Enregistre</button>
        </form>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

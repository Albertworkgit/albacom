<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Facebook Style</title>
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

        .login-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
        }

        .login-title {
            font-size: 24px;
            color: #1877f2;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1rem;
        }

        .login-btn {
            background-color: #1877f2;
            color: white;
        }

        .login-btn:hover {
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
    <div class="login-container">
        <h1 class="login-title">AlbaCom</h1>
        <form action="instance.php" method="post">
            <div class="mb-3">
                <label for="email" class="form-label">numéro de mobile</label>
                <input type="text" class="form-control" name="numero" id="email" placeholder="Entrez votre numero de telephone">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Entrez votre mot de passe">
            </div>
            <button type="submit" name="btn_login" class="btn btn-primary login-btn w-100">Connexion</button>
        </form>
        <div class="small-text">
            <p><a href="inscription.php" class="text-primary">Créer un nouveau compte</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

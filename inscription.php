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
        <h1 class="signup-title">Créer un compte</h1>
        <form action="instance.php" method="post">
            <div class="mb-3">
                <label for="first-name"  class="form-label">Prénom Postnom</label>
                <input type="text" name="nom" class="form-control" id="first-name" placeholder="Entrez votre prénom">
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Numero de telephone</label>
                <input type="text" name="num_tel" class="form-control" require id="email" placeholder="Entrez votre numero de télephone">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="Entrez votre mot de passe">
            </div>
            
            <div class="mb-3">
                <label for="gender" class="form-label">Genre</label>
                <select class="form-select" name="genre" id="gender">
                    <option value="m">Homme</option>
                    <option value="f">Femme</option>
                </select>
            </div>
            <button type="submit" name="create_compte" class="btn btn-primary signup-btn w-100">S'inscrire</button>
        </form>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

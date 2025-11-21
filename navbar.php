<!DOCTYPE html>
<html lang="fr">
<head>
    <?php  session_start(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu AlbaCom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            background-color: #1877f2; /* Couleur principale de Facebook */
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .navbar-brand:hover {
            color: #dfe3ee;
        }

        .navbar-nav .nav-link {
            color: white;
            font-size: 1.2rem;
        }

        .navbar-nav .nav-link:hover {
            color: #dfe3ee;
        }

        .search-bar {
            width: 100%;
            max-width: 300px;
        }

        .icon-btn {
            background-color: transparent;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .icon-btn:hover {
            color: #dfe3ee;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand" href="#"><strong>AlbaCom  </strong>(<?php echo $_SESSION["session_name_user"];?>) </a>

            <!-- Barre de recherche -->
            <form class="d-flex search-bar ms-auto">
                <input class="form-control me-2" type="search" placeholder="Rechercher" aria-label="Search">
                <button class="btn btn-light" type="submit">🔍</button>
            </form>

            <!-- Icônes -->
            <div class="ms-auto d-flex">
                <button class="icon-btn me-3" title="Messages">📩</button>
                <a class="btn primary text-white" href="logout.php">déconnexion</a>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

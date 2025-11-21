<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Discussions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .conversation-list {
            max-width: 600px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
            overflow: hidden;
        }

        .conversation-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
        }

        .conversation-item:hover {
            background-color: #f8f9fa;
        }

        .conversation-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .conversation-details {
            flex-grow: 1;
            overflow: hidden;
        }

        .conversation-name {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .conversation-preview {
            font-size: 0.9rem;
            color: #6c757d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .conversation-time {
            font-size: 0.8rem;
            color: #adb5bd;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <?php
    include_once("navbar.php");    
    ?>
    <div  class="conversation-list mt-5">
        <!-- Exemple de conversations -->
                    <?php
                          include("base_de_donnees.php");
                          @session_start();
                          $numero=$_SESSION["session_user"];
                          $con = connectDatabase();
                          $req=$con->prepare("SELECT * FROM t_utilisateurs where num_tel<>?");
                          $req->execute([$numero]);
                          
                         /*  while($res=$req->fetch()){
                            $numero2=$res['num_tel'];
                            $req1=$con->prepare("SELECT * FROM t_messsages where num_envoyeur=? and num_recepteur=? ORDER by date_jour DESC limit 0,1  ");
                            $req1->execute([$numero,$numero2]);
                            while($res1=$req1->fetch()){*/
                                foreach ($req as $row) {
                                    $valeur = $row['prenom'];
                                    $premierCaractere = substr($valeur, 0, 1); // Obtenir le premier caractère
                        ?>
                        <a href="conversation.php?numero=<?php echo $row['num_tel']; ?>" style="text-decoration:none">
                    <div class="conversation-item">
                        <h2  alt="Avatar" class="conversation-avatar bg-success text-white text-center"><strong><?php echo $premierCaractere . PHP_EOL; ?></strong></h2>
                        <div class="conversation-details">
                            <div class="conversation-name"><?php echo $row['prenom']; ?></div>
                            <div class="conversation-preview"> ...... </div>
                        </div>
                        <div class="conversation-time">2025</div>
                    </div>
                    </a>
            <?php
                //}
            
             //}
            }
            ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

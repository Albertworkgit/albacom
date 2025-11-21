<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlbaCom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .chat-container {
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        .sidebar {
            background-color: #f1f1f1;
            width: 30%;
            padding: 1rem;
            overflow-y: auto;
        }

        .message-area {
            background-color: #fff;
            width: 70%;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .message {
            background-color: #f0f0f0;
            padding: 0.8rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            max-width: 60%;
        }

        .message.sent {
            background-color: #d4f3c2;
            align-self: flex-end;
        }

        .message-input {
            margin-top: auto;
        }
    </style>
</head>
<body>

    <?php 
    include_once('navbar.php');
    include("base_de_donnees.php");
    @session_start();

    ?>
    <div class="chat-container">
        <!-- Sidebar pour les discussions -->
        <div class="sidebar">
            <?php           
                          $envoyeur=$_GET['numero'];
                          $con = connectDatabase();
                          $req=$con->prepare("SELECT * FROM t_utilisateurs where num_tel=? ");
                          $req->execute([$envoyeur]);
                          while($res=$req->fetch()){
                            ?>
            <ul class="list-group">
                <li class="list-group-item"><strong><?php echo $res['prenom'] ?></strong></li>
            </ul>
            <?php
                }
            ?>
        </div>

        <!-- Zone de messages -->
        <div class="message-area">
            <?php
           
                        
                          
                          $receveur=$_SESSION["session_user"];
                          $con = connectDatabase();
                          $req=$con->prepare("SELECT * FROM t_messsages where num_envoyeur=? and num_recepteur=? OR num_envoyeur=? and num_recepteur=?  ORDER by date_jour DESC ");
                          $req->execute([$envoyeur,$receveur,$receveur,$envoyeur]);
                          while($res=$req->fetch()){
                            
                            ?>
            <div class="messages">
                <?php if($receveur==$res['num_recepteur']){ ?>
                <div class="message"><?php  echo $res['messages']; ?></div>
                <?php } else{  ?>
                <div class="message sent bg-primary"><?php echo $res['messages']; ?></div>
                <?php }?>
            </div>
            <?php
                
             }
            ?>
            <!-- Zone d'entrée -->
            <form action="instance.php" method="post">
                <div class="input-group message-input">
                        <input type="text" class="d-none" name="numero_recev" value="<?php echo $numero=$_GET['numero'];?>">
                        <input type="text" name="message_envoyer" class="form-control" placeholder="Écrire un message...">
                        <button name="send_message" class="btn btn-primary">Envoyer</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

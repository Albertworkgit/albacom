<?php
function connectDatabase() {
    $pdo = new PDO("mysql:host=localhost;dbname=bd_tp_securite_l3", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}

function saveMessage($num_envoyeur, $num_recepteur, $messages, $signature, $date_jour ,$heures) {
    $pdo = connectDatabase();
    $stmt = $pdo->prepare("INSERT INTO t_messsages (num_envoyeur, num_recepteur, messages, signature, date_jour,heures) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$num_envoyeur, $num_recepteur, $messages, $signature, $date_jour,$heures ]);
}

function creeCompte($num_tel, $nom, $genre, $password) {
    $pdo = connectDatabase();
    $req1=$pdo->prepare('SELECT * FROM t_utilisateurs where num_tel=?');
    $req1->execute([$num_tel]);
    if($rep=$req1->fetchAll()){
        echo "<script text='javascript'>
                if(confirm('cette numero est déjà utilisé par une autres personne')){window.location.href='inscription.php';}
                </script>";
    }
    else{
        $stmt = $pdo->prepare("INSERT INTO t_utilisateurs(prenom, num_tel, mdps, genre) VALUES (?,?,?,?)");
        $stmt->execute([$nom, $num_tel, $password, $genre ]);
        echo "<script text='javascript'>
                            if(confirm(' compte crée avec success ')){window.location.href='login.php';}
                            </script>";
    }
}

function getMessages() {
    $pdo = connectDatabase();
    $stmt = $pdo->query("SELECT * FROM t_messsages");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

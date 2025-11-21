<?php  
    require ("ma_class.php");
    include('base_de_donnees.php');
    require_once 'envoi_reception.php';

    if(isset($_POST['btn_login']) && ($_SERVER["REQUEST_METHOD"] == "POST")){
        $con = connectDatabase();
        $numero = $_POST["numero"];
        $password_user =$_POST["password"];
        $login_util=new login($con);
        $login_util->se_connecter($numero,$password_user);
    }
    if(isset($_POST['send_message']) && ($_SERVER["REQUEST_METHOD"] == "POST")){
        $messages = $_POST['message_envoyer'];
        $num_envoyeur=$_SESSION["session_user"]; 
        $num_recepteur=$_POST['numero_recev'];
        $date_jour=date("Y-m-d"); 
        $heures=date("H:i:s");
        //sendMessage($message);
        sendMessage($num_envoyeur, $num_recepteur, $messages, $date_jour,$heures);
        echo "Messages enregistrés : " . PHP_EOL;
        readMessages();
    }
    if(isset($_POST['create_compte']) && ($_SERVER["REQUEST_METHOD"] == "POST")){
        $nom = $_POST['nom'];
        $num_tel=$_POST["num_tel"]; 
        $genre=$_POST['genre'];
        $password=$_POST['password'];
        creeCompte($num_tel, $nom, $genre, $password);
    }
?>

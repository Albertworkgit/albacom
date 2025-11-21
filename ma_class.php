<?php
 session_start();
class login{
    public $con;

    public function __construct($connexion){
        $this->con=$connexion;
        
    }
    public function se_connecter($numero,$password_user){
        $req=$this->con->prepare("SELECT * from  t_utilisateurs where num_tel=? and mdps=?");
        $req->execute(array($numero,$password_user));    
        if($result=$req->fetch()){
            
            $req=$this->con->prepare("SELECT * from t_utilisateurs where num_tel=? ");
            $req->execute(array($numero));
            while($res=$req->fetch()){
                $_SESSION["session_user"] = $res["num_tel"];
                $_SESSION["session_name_user"] = $res["prenom"];
            }
            echo "<script text='javascript'>
                    if(confirm('connexion reussi')){window.location.href='list_conver.php';}
                    </script>";
        }
        else {
            echo "<script text='javascript'>
                    if(confirm('identification est incorrect')){window.location.href='login.php';}
                    </script>";
        }
       
    }
    
}

?>



<?php
     require_once 'config.php';

     $privateKey = openssl_pkey_get_private(PRIVATE_KEY);
     if (!$privateKey) {
         die("Erreur : La clé privée n'est pas valide.");
     } else {
         echo "La clé privée est correctement chargée.";
     }
?>
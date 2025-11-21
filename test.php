<?php
require_once 'envoi_reception.php';

$messages = "helo.";
$num_envoyeur="77"; $num_recepteur="55";  $date_jour=date("Y-m-d"); $heures=date("H:i:s");
//sendMessage($message);
sendMessage($num_envoyeur, $num_recepteur, $messages, $date_jour,$heures);

echo "Messages enregistrés : " . PHP_EOL;
readMessages();
?>


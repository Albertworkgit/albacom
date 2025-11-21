<?php
require_once 'base_de_donnees.php';
require_once 'signature.php';

function sendMessage($num_envoyeur, $num_recepteur, $messages, $date_jour,$heures) {
    $signature = generateSignature($messages);
    saveMessage($num_envoyeur, $num_recepteur, $messages, $signature, $date_jour,$heures);
}

function readMessages() {
    $messages = getMessages();
    foreach ($messages as $msg) {
        $isValid = verifySignature($msg['messages'], $msg['signature']);
        echo "Message : " . $msg['messages'] . PHP_EOL;
        echo $isValid ? "Signature valide." : "Signature invalide." . PHP_EOL;
    }
}
?>


<?php
require_once 'config.php';
function generateSignature($messages) {
    $privateKey = PRIVATE_KEY;
    openssl_sign($messages, $binarySignature, $privateKey, OPENSSL_ALGO_SHA1);
    return $binarySignature;
}

function verifySignature($messages, $signature) {
    $publicKey = PUBLIC_KEY;
    return openssl_verify($messages, $signature, $publicKey, OPENSSL_ALGO_SHA1) === 1;
}
?>

<?php

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.groq.com",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => true,
]);

$result = curl_exec($ch);

if(curl_errno($ch)){
    echo "ERRO: " . curl_error($ch);
} else {
    echo "OK";
}

curl_close($ch);
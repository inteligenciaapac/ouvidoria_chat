<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$mensagem = $_POST['mensagem'] ?? '';

if(empty($mensagem)){
    exit("Mensagem vazia");
}

$apiKey = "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";

$dados = [
    "model" => "llama-3.3-70b-versatile",
    "messages" => [
        [
            "role" => "system",
            "content" => "Você é o assistente virtual da Ouvidoria Universitária. Responda de forma educada, objetiva e curta."
        ],
        [
            "role" => "user",
            "content" => $mensagem
        ]
    ],
    "temperature" => 0.5
];

$json = json_encode($dados, JSON_UNESCAPED_UNICODE);

$ch = curl_init();

curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.groq.com/openai/v1/chat/completions",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $apiKey
    ],
    CURLOPT_POSTFIELDS => $json
]);

$resposta = curl_exec($ch);

if(curl_errno($ch)){
    exit("Erro CURL: " . curl_error($ch));
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

$resultado = json_decode($resposta, true);

if($httpCode != 200){
    echo "<pre>";
    print_r($resultado);
    exit;
}

echo $resultado['choices'][0]['message']['content'] ?? "Sem resposta";
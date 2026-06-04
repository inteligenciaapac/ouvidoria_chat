<?php

$caminho = "C:/Program Files/VertrigoServ/www/uespi4/ssl/cacert.pem";

echo $caminho . "<br><br>";

echo file_exists($caminho)
    ? "Arquivo encontrado"
    : "Arquivo NÃO encontrado";
?>
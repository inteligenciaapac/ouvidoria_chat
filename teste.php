<?php

$senha = 'admin123';

$hash = '$2y$10$U2xlF9.YvGk9bFmC4fG8UeKzI8qXp6z3v7yRWWKjLmW77o0gK2M2q';

if (password_verify($senha, $hash)) {
    echo "Senha correta";
} else {
    echo "Senha incorreta";
}
<?php
$conexao = mysqli_connect("localhost", "root", "", "astronews_pap");

if (!$conexao) {
    exit("Não foi possível ligar à base de dados.");
}

mysqli_set_charset($conexao, "utf8mb4");

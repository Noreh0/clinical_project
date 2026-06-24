<?php

$host = "localhost";
$user = "root";
$password = "1234";
$banco = "clinica";

$conexao = mysqli_connect($host, $user, $password, $banco);

if (!$conexao){
    die("Erro na conexão!");
}

?>
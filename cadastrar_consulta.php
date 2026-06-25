<?php
include("conexao.php");

$nome = $_POST['nome_paciente'];
$email = $_POST['email_paciente'];
$celular = $_POST['celular_paciente'];
$id_atendimento = $_POST['id_atendimento'];
$observacao = $_POST['observacao_paciente'];

if ($id_atendimento === '') {
    die("Selecione uma especialidade válida.");
}

$sql = "INSERT INTO paciente(nome_paciente, email_paciente, celular_paciente, atendimento_id, observacao_paciente)
        VALUES('$nome', '$email', '$celular', '$id_atendimento', '$observacao')";

if (mysqli_query($conexao, $sql)) {
    header("Location: sucesso.php");
    exit;
}

die("Não foi possível salvar a consulta.");

?>
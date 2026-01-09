<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet"href="./css/bootstrap.min.css">

</head>

<body>

<div class="container">
<div class="row">

<!-- inicio php-->
<?php

include "conexao.php";
//verificação de dados enviados via post para a evitação do erro undefined key

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //recebendo valores do formulario
    //usamos mysqli_real_escape_string pot segurança contra sql injection basica

    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
$endereco = mysqli_real_escape_string($conn, $_POST['endereco']);
$telefone = mysqli_real_escape_string($conn, $_POST['telefone']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$data_nascimento = mysqli_real_escape_string($conn, $_POST['data_nascimento']);

//montando query sql

$sql = "INSERT INTO 'pessoas'('nome','endereco','telefone','email','data_nascimento)
VALUES ('$nome','$endereco','$telefone','$email','$data_nascimento')";

//mysqli_query correto para executar a inserção

if (mysqli_query($conn, $sql)){
mensagem("$nome cadastrado com sucesso!","sucess");
}else{
    mensagem("$nome não foi cadastrado!","danger");;
}
}else{
echo "<div class+'alert alert-warning'>Por favor, envie o formulário primeiro.</div>";
}
?>
<div class="form-group">
<a href="index.php" class="btn btn btn-primary">Voltar Cadastro</a>
</div>


</div>

</body>
<!--JavaScript bootStrap -->

<script src="./js/bootstrap.bundle.min.js">
</script>

</html>
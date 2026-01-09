<!-- iniciando php-->
 <?php
 
//criando variavel
$server ="localhost";//caso estivesse hospedado em web ou servidor, informe a url
$user = "root";//root porque o usuario pode ser mudado
$pass = '123456';//caso nosso banco tivesse senha
$bd = "empresa";//se conectando ao banco

//usando uma função do php para se conectar ao banco de dados
//passando parametros para a função mysqli_connect()
//usando if() estamos verificando se foi ou não conectado
if($conn = mysqli_connect($server,$user,$pass,$bd)){
    //se conectar aparecera a mensagem
    echo "Conectado!";
}else// caso não seja:
    echo "Erro!";

    //criando uma função
    function mensagem($texto,$tipo)
{
    echo"<div class='alert alert-$tipo' role='alert'>
    $texto
    </div>";
};
?>
<!--php finalizado-->

<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "novautoconcessionaria";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erro ao conectar: " . $conn->connect_error);
}

$nome = $_POST['nome'];
$email = $_POST['email'];
$whatsapp = $_POST['whatsapp'];
$carro = $_POST['carro'];
$marca = $_POST['marca'];
$marca = $_POST['ano_fabricacao'];

$sql = "INSERT INTO clientes (nome, marca, ano_fabricacao, email, whatsapp, carro)
        VALUES ('$nome', '$email', '$whatsapp', '$carro', '$marca', '$ano_fabricacao')";

if ($conn->query($sql) === TRUE) {
    echo "Dados enviados com sucesso!";
} else {
    echo "Erro: " . $conn->error;
}
header("Location: index.php"); 
exit();


$conn->close();

?>


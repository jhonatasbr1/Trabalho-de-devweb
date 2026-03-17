<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../usuario/login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "novautoconcessionaria");

$nome = $_POST["nome"];
$preco = $_POST["preco"];
$marca = $_POST["marca"];
$ano_fabricacao = $_POST["ano_fabricacao"];

# PROCESSAR IMAGEM
$imagem = $_FILES["imagem"]["name"];
$tmp = $_FILES["imagem"]["tmp_name"];

$novoNome = uniqid() . ".jpg";  # nome único para cada imagem
move_uploaded_file($tmp, "../uploads/" . $novoNome);

# INSERIR NO BANCO
$conn->query("INSERT INTO carros (nome, preco, imagem, marca, ano_fabricacao) 
              VALUES ('$nome', '$preco', '$novoNome', '$marca', '$ano_fabricacao')");

header("Location: admin.php");
exit;
?>


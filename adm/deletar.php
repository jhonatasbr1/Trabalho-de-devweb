<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../usuario/login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "novautoconcessionaria");

$id = $_GET["id"];

# Pega a imagem para apagar
$carro = $conn->query("SELECT imagem FROM carros WHERE id=$id")->fetch_assoc();
unlink("../uploads/" . $carro["imagem"]);

# Apaga no banco
$conn->query("DELETE FROM carros WHERE id=$id");

header("Location: admin.php");
exit;
?>

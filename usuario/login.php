<?php


if (isset($_SESSION["admin"])) {
    header("Location: ../adm/admin.php");
    exit;
}

session_start();
$conn = new mysqli("localhost", "root","","novautoconcessionaria");

if(isset($_POST['usuario'])){
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);

    $sql = "SELECT * FROM admin WHERE usuario='$usuario' AND senha='$senha'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION["admin"] = $usuario;
        header("Location: ../adm/admin.php"); // página de admin
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de loggin</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="container">
        <form action="" method="POST">
            <h1>Entrar na Plataforma</h1>
            <div class="input-container">
                <input placeholder="Usuário" type="text" name="usuario" required>
                
            </div>

            <div class="input-container">
                <input placeholder="Senha" type="password" name="senha" required>
                <a href="#">Esqueci minha senha</a>
            </div>
            <button type="submit" class="submit-button">Entrar</button>
            
            <div class="cadastrar-link">
                <p>Não está cadastrado? <a href="#">Cadastrar</a></p>
            </div>
        </form>
    </div>
    
</body>
</html>
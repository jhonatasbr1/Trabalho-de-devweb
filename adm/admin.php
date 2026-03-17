<?php

session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../usuario/login.php");
    exit;
}

# Conecta ao banco
$conn = new mysqli("localhost", "root", "", "novautoconcessionaria");

# Busca todos os carros
$carros = $conn->query("SELECT * FROM carros");
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="admin.css">
<meta charset="UTF-8">
<title>Painel ADM</title>

</head>
<body>
<header class="menu">
    <h1>Painel Administrativo NovAuto</h1>
    <label class="theme-switch" title="Alternar modo">
      <input type="checkbox" id="theme-toggle" aria-label="Alternar modo">
      <span class="slider">
        <span class="icon sun">☀️</span>
        <span class="icon moon">🌙</span>
      </span>
    </label>
    <a href="logout.php" class="btn-sair">Sair</a>
</header>

<!-- FORMULÁRIO DE CADASTRO -->
<div class="box">
  <h2>Cadastrar Carro</h2>
  <form action="cadastrar.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="nome" placeholder="Modelo" required>
    <input type="text" name="marca" placeholder="Marca" required>
    <input type="text" name="ano_fabricacao" placeholder="Ano de Fabricação" required>
    <input type="number" name="preco" placeholder="Preço" step="0.01" required>
    <input type="file" name="imagem" required>
    <button type="submit">Cadastrar</button>
  </form>
</div>

<!-- LISTA DE CARROS --> 

<h3>Carros cadastrados:</h3>

<div class="carros-grid">
<?php while ($c = $carros->fetch_assoc()): ?>

<div class="carro">
  <img src="../uploads/<?= $c['imagem'] ?>" alt="<?= $c['nome'] ?>">
  <p><b><?= $c['nome'] ?></b></p>
  <p><b><?= $c['marca'] ?></b></p>
  <p><b><?= $c['ano_fabricacao'] ?></b></p>
  <p><b>R$ <?= number_format($c['preco'], 2, ",", ".") ?></b></p>
  <a href="deletar.php?id=<?= $c['id'] ?>">Excluir</a>
</div>

<?php endwhile; ?>
</div>

</body>

<script src="modoclaro.js"></script>
</html>

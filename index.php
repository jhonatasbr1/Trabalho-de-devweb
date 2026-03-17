<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Concessionária NovAuto</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <header id="inicio">
    <h1>Concessionária NovAuto</h1>
    <p>Os melhores carros novos e seminovos!</p>
      <span id="modo-emoji" style="font-size: 1.7em; position: absolute; right: 90px; top: 22px;">🌙</span>
      <label class="switch">
        <input type="checkbox" id="modo-btn" onclick="alternarModo()">
        <span class="slider"></span>
      </label>
  </header>

  <nav>
    <a href="#inicio" >Início</a>
    <a href="#estoque">Estoque</a>
    <a >Contato</a>
  </nav>

  <main id="estoque">
    <h2>Nosso Estoque</h2>

                           <!--Layout dos carros -->

    <div class="carros" id="carros">
      <?php
        $conn = new mysqli("localhost", "root", "", "novautoconcessionaria");
        $carros = $conn->query("SELECT * FROM carros");

        while ($c = $carros->fetch_assoc()):
      ?>
        <div class="carro">
        <img src="uploads/<?= $c['imagem'] ?>" alt="<?= $c['nome'] ?>">
        <h3><?= $c['nome'] ?></h3>
        <h3><?= $c['marca'] ?></h3>
        <h3><?= $c['ano_fabricacao'] ?></h3>
        <p>R$ <?= number_format($c['preco'],2,",",".") ?></p>
        <button>Comprar</button>
        </div>
      <?php endwhile; ?>
    </div>
                          


                          <!--popup -->

                          
    <div id="popup" class="popup">
      <div class="popup-caixa">
          <span id="fechar">&times;</span>
          <h3>Entraremos em contato</h3>
          <p>Preencha os Dados</p>
         <form action="formulario.php" method="POST">
              <input type="text" name="nome" placeholder="Nome" required>
              <input type="email" name="email" placeholder="Email" required>
              <input type="tel" name="whatsapp" placeholder="(99) 99999-9999" required>
              <input type="hidden" id="carroEscolhido" name="carro">
              <button type="submit">Enviar</button>
        </form>
                         
    </div>
          
  
<script>
  const popup = document.getElementById("popup");
  const fechar = document.getElementById("fechar");
  const carroInput = document.getElementById("carroEscolhido");

  const botoesComprar = document.querySelectorAll(".carro button");

  botoesComprar.forEach(botao => {
    botao.addEventListener("click", () => {
        const nomeCarro = botao.previousElementSibling.previousElementSibling.textContent;
        carroInput.value = nomeCarro; // envia para o form
        popup.style.display = "flex";
    });
});

fechar.onclick = () => popup.style.display = "none";

</script>



  </main>

  <footer>
    <p>📞 Contato: (31) 99999-9999 | ✉️ NovAuto@contato.com.br</p>
    <p>&copy; 2025 NovAuto Concessionária</p>
  </footer>

  <script src="funcionaconce.js"></script>
</body>
</html>

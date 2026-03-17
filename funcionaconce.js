function comprar(modelo) {
  alert("Você selecionou o carro: " + modelo + " 🚗");
}


function alternarModo() {
  const body = document.body;
  const botao = document.getElementById("modo-btn");
  const emoji = document.getElementById("modo-emoji");

  body.classList.toggle("dark");

  if (body.classList.contains("dark")) {
    emoji.textContent = "☀️";
  } else {
    emoji.textContent = "🌙";
  }
}

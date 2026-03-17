// Modo claro/escuro usando checkbox toggle
document.addEventListener('DOMContentLoaded', function() {
  const toggle = document.getElementById('theme-toggle');
  if (!toggle) return;

  function aplicarModo(modo){
    if(modo === 'escuro'){
      document.body.classList.add('dark');
      toggle.checked = true;
    } else {
      document.body.classList.remove('dark');
      toggle.checked = false;
    }
  }

  // Carregar preferência salva
  const modoSalvo = localStorage.getItem('modo') || 'claro';
  aplicarModo(modoSalvo);

  // Ao mudar o checkbox, salvar preferência
  toggle.addEventListener('change', function(){
    if(this.checked){
      aplicarModo('escuro');
      localStorage.setItem('modo','escuro');
    } else {
      aplicarModo('claro');
      localStorage.setItem('modo','claro');
    }
  });
});

function comprar(modelo) {
  alert('Você selecionou: ' + modelo);
}

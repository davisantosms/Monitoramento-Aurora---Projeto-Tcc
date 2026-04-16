
const palavras = [' Monitoramento', ' Desempenho ', ' Produtividade']; 
const elemento = document.getElementById('trade');
let index = 0;

function trocarPalavra() {
  
  elemento.style.opacity = 0;

  setTimeout(() => {
    
    index = (index + 1) % palavras.length;
    elemento.textContent = palavras[index];

    
    elemento.style.opacity = 1;
  }, 1200); 
}

// inicia o loop
setInterval(trocarPalavra, 5000); 
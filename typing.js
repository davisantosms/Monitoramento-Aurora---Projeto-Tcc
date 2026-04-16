 document.addEventListener('DOMContentLoaded', () => {
      const text = "Monitoramento";
      const el = document.querySelector('#typing');

      if (!el) {
        console.error('Elemento #typing não encontrado. Verifique se existe <span id="typing"></span> no HTML.');
        return;
      }

      let index = 0;
      let isDeleting = false;

  
      const typingDelay = 200;   // digitação
      const erasingDelay = 20;   // apagar
      const endDelay = 5000;     // pausa ao terminar de escrever
      const restartDelay = 500;  // pausa antes de recomeçar
      

      function loop() {
        if (!isDeleting && index < text.length) {
          el.textContent = text.slice(0, ++index);
          setTimeout(loop, typingDelay);

        } else if (isDeleting && index > 0) {
          el.textContent = text.slice(0, --index);
          setTimeout(loop, erasingDelay);

        } else if (!isDeleting && index === text.length) {
          isDeleting = true;
          setTimeout(loop, endDelay);

        } else if (isDeleting && index === 0) {
          isDeleting = false;
          setTimeout(loop, restartDelay);
        }
      }

      loop();

    });
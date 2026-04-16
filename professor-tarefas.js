// Toast e alertas com SweetAlert2
const Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 2200,
  timerProgressBar: true,
  background: '#f0f0f0',
  iconColor: '#007bff',
  customClass: { title: 'swal-title-toast' },
  didOpen: (toast) => {
    toast.style.boxShadow = "0 4px 15px rgba(0,0,0,0.12)";
  }
});

window.showFlash = function(msg, type) {
  if (!msg) return;
  Toast.fire({ icon: type, title: msg });
}

window.confirmarExcluir = function(form) {
  Swal.fire({
    title: 'Excluir tarefa?',
    text: 'Esta ação não pode ser desfeita.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sim, excluir',
    cancelButtonText: 'Cancelar',
    background: '#fff'
  }).then(result => { if (result.isConfirmed) form.submit(); });
  return false;
}

window.confirmarConcluir = function(form) {
  Swal.fire({
    title: 'Marcar como concluída?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Sim, marcar',
    cancelButtonText: 'Cancelar'
  }).then(result => { if (result.isConfirmed) form.submit(); });
  return false;
}





// funcao do enter

const input = document.getElementById("descricao");
const form = input?.closest("form");

if (input && form) {
  input.addEventListener("keypress", e => {
    if (e.key === "Enter") {
      e.preventDefault();
      form.submit();
    }
  });
}

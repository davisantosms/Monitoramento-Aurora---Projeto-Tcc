// USEI A BIBLIOTECA DO SWALL
const Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 2000,
  timerProgressBar: true,
  background: '#f0f0f0',
  iconColor: '#007bff',
  customClass: {
    title: 'swal-title-toast'
  }
});

// deixei o location comentado p facilitar minha vida rs


function abrirTarefas() {
  Toast.fire({
    icon: 'info',
    title: 'Abrindo Tarefas...'
  });
     setTimeout(() => {
    window.location.href = "tarefas.php";
  }, 2000); // 2000ms = tempo do toast
  

  // window.location.href = "tarefas.php";
}

function abrirCalendario() {
  Toast.fire({
    icon: 'info',
    title: 'Abrindo Calendario...'
  });
  setTimeout(() => {
    window.location.href = "calendario.php";
  }, 2000); // 2000ms = tempo do toast
  // window.location.href = "professores.php";
}

function abrirBoletim() {
  Toast.fire({
    icon: 'info',
    title: 'Abrindo Boletim...'
  });
  // window.location.href = "boletim.php";
}

function abrirCalendaio() {
  Toast.fire({
    icon: 'info',
    title: 'Abrindo Calendário Escolar...'
  });

}

function abrirAvisos() {
  Toast.fire({
    icon: 'info',
    title: 'Abrindo Avisos...'
  });
  // window.location.href = "avisos.php";
}


//AREA DO PROFESSOR AGORA

function tarefasProfessor(){
  Toast.fire({
    icon: 'success',
    title: 'Abrindo Tarefas do professor...'
  });
    setTimeout(() => {
    window.location.href = "prof-tarefas.php";
  }, 2000); // 2000ms = tempo do toast
}

function abrirPlanejamento() {
  Toast.fire({
    icon: 'success',
    title: 'Abrindo Minhas Notas...'
  });
    setTimeout(() => {
    window.location.href = "planejamento.php";
  }, 2000); // 2000ms = tempo do toast
}

function  abrirLoginFail(){
  Toast.fire({
    icon: 'error',
    title: 'Erro ao Fazer o Login'

  })
  setTimeout(2000
  );
}
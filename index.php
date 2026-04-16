

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <!--  METADADOS BÁSICOS  -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Monitoramento Aurora</title>
  <meta name="description" content="Sistema de monitoramento escolar inteligente — acompanhe o desempenho de alunos e professores em tempo real.">

  <!--  FAVICON  -->
  <link rel="icon" type="image/png" href="./img/logo.webp">

  <!-- Estilos da página principal -->

<link rel="stylesheet" href="../assets/css/pages/index.css">

  <!--  ÍCONES  -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <!--  ANIMAÇÕES E BIBLIOTECAS  -->
  <script src="https://unpkg.com/scrollreveal@4.0.0/dist/scrollreveal.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<section class="section"> <!-- SECTION 1 -->
  <div class="neve-container"></div>

      <div class="general">
      <nav>
        <div class="links">
          <ul class="menu">
            <li><a href="#section">Inicio</a></li>
            <li><a href="#section2">Sobre</a></li>
            <li><a href="#faq">Faq</a></li>
            <li><a href="#section4">Infos</a></li>
            <li><a href="#section5">Suporte</a></li>
          </ul> <!--menu -->
        
<ul class="menu2">

  <li class="login"><a id='abrir-log'>Login</a></li>


                        
  <li class="cadastro"><a id='abrir-cad'>Cadastre-se</a></li>

  <li class="theme">
    <button id="themeToggle">
      <i class="bi bi-sun"></i>
    </button>
  </li>
</ul>

      </div> <!--links -->
      </nav>
      </div> <!-- general -->



 <div class="container">
    <h1>
      <span id="typing"></span><br>
      do desempenho <br>
      escolar
    </h1>
  </div>

<div class="container2">
  Com o monitoramento escolar, cada passo do aprendizado é registrado,<br> 
  permitindo decisões rápidas, turmas mais engajadas e resultados consistentes.
</div>

<div class="btns">

<input class="btn2" type="button" value="Monitore ">

</div>



<svg class="blob" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
  

  <defs>
    <clipPath id="mask-blob">
      <path transform="translate(100 100)">
        <animate attributeName="d" dur="13s" repeatCount="indefinite"
          values="
          M36.8,-61.2C50.1,-56,65,-51.1,70.7,-40.9C76.4,-30.8,72.8,-15.4,72.8,0C72.7,15.4,76.3,30.7,70.1,40C64,49.3,48.1,52.5,34.7,57.8C21.4,63,10.7,70.4,-0.1,70.6C-11,70.8,-21.9,63.9,-31.6,56.6C-41.3,49.2,-49.7,41.4,-56.7,31.9C-63.8,22.4,-69.4,11.2,-70.4,-0.6C-71.4,-12.3,-67.7,-24.7,-60.7,-34.2C-53.7,-43.8,-43.4,-50.5,-32.7,-57.3C-22,-64,-11,-70.7,0.4,-71.4C11.7,-72,23.5,-66.5,36.8,-61.2Z;
          M39.2,-69.2C52.3,-60.3,65.4,-52.8,71.2,-41.5C77,-30.2,75.5,-15.1,73.8,-1C72.2,13.2,70.4,26.4,64.9,38.3C59.5,50.1,50.2,60.6,38.8,64.1C27.4,67.6,13.7,64.2,-0.9,65.9C-15.6,67.5,-31.1,74.2,-41.6,70.1C-52,66,-57.2,51,-66,37.5C-74.9,24,-87.3,12,-91.1,-2.2C-94.9,-16.4,-90.2,-32.9,-79,-42.4C-67.9,-51.8,-50.4,-54.4,-36.1,-62.6C-21.9,-70.8,-11,-84.6,1,-86.4C13.1,-88.2,26.1,-78,39.2,-69.2Z;
          M38.9,-57.9C52.2,-59.6,66,-52.9,73.6,-41.8C81.3,-30.7,82.6,-15.4,81.2,-0.8C79.7,13.7,75.5,27.4,69.2,40.8C62.9,54.2,54.7,67.3,42.8,73.1C30.9,78.9,15.5,77.5,1.2,75.5C-13.1,73.4,-26.2,70.8,-33.6,62.4C-40.9,53.9,-42.4,39.6,-45.7,28.3C-49.1,16.9,-54.3,8.4,-59.9,-3.2C-65.5,-14.9,-71.4,-29.8,-69.8,-44.1C-68.1,-58.5,-59,-72.4,-46.1,-71C-33.2,-69.5,-16.6,-52.8,-1.9,-49.5C12.8,-46.2,25.5,-56.3,38.9,-57.9Z;
          M36.8,-61.2C50.1,-56,65,-51.1,70.7,-40.9C76.4,-30.8,72.8,-15.4,72.8,0C72.7,15.4,76.3,30.7,70.1,40C64,49.3,48.1,52.5,34.7,57.8C21.4,63,10.7,70.4,-0.1,70.6C-11,70.8,-21.9,63.9,-31.6,56.6C-41.3,49.2,-49.7,41.4,-56.7,31.9C-63.8,22.4,-69.4,11.2,-70.4,-0.6C-71.4,-12.3,-67.7,-24.7,-60.7,-34.2C-53.7,-43.8,-43.4,-50.5,-32.7,-57.3C-22,-64,-11,-70.7,0.4,-71.4C11.7,-72,23.5,-66.5,36.8,-61.2Z
          " />
      </path>
    </clipPath>
  </defs>

  <image 
    clip-path="url(#mask-blob)" 
    height="200" 
    width="200" 
    xlink:href="https://images.unsplash.com/photo-1527822618093-743f3e57977c?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1170" 
    preserveAspectRatio="xMidYMid slice"
  />
</svg>



<?php include '../view/login.php'; ?>
<?php include '../view/cadastro.php'; ?>


<div class="toast-container" id="toast-container"></div>

<!-- Coloquei assim, pq o modal cad e o log tava me confundindo dms, fiz assim pra facilitar a construcao do banco de dados assim fica muito mais claro pra mim -->
  </section>



<section class="section2" id="section2">
  <div class="sobre">
    <h1>Sobre <span>nós</span></h1>
  </div>

  <div class="geral">
    <div class="bloco1">
      <i class="bi bi-lightbulb"></i>
      <h1>Performance</h1>
      <p>Metodologias ativas e recursos interativos para um aprendizado dinâmico e eficaz.</p>
    </div>

    <div class="bloco2">
      <i class="bi bi-award"></i>
      <h1>Objetivo</h1>
      <p>Facilitar a vida do Aluno e do professor ajudando a analisar e editar dados de forma dinâmica.</p>
    </div>

    <div class="bloco3">
      <i class="bi bi-discord"></i>
      <h1>Suporte</h1>
      <p>Nosso suporte é por meio do discord. Lá o atendimento é mais dinâmico e o atendimento vira uma via de mão dupla.</p>
    </div>

    <div class="bloco4">
      <i class="bi bi-shield-check"></i>
      <h1>Segurança</h1>
      <p>Nosso site é totalmente seguro, algo confiável onde você pode confiar.</p>
    </div>
  </div>
</section>






<section class="section-faq" id="faq">
  <div class="faq-header">
    <h1>Perguntas <span class="highlight">Frequentes</span></h1>
    <p class="faq-subtitle">Tire suas dúvidas sobre nosso sistema de monitoramento escolar</p>
  </div>

  <div class="faq-container">
    <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
      <div class="faq-question">
        <h3>Preciso deixar o computador ligado o dia todo?</h3>
        <div class="faq-icon">
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>

      <div class="faq-answer">
        <p>Não! O sistema funciona em nuvem, você pode acessar de qualquer dispositivo conectado à internet. Nossa infraestrutura garante disponibilidade 24/7.</p>
      </div>
    </div>

    <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
      <div class="faq-question">
        <h3>O sistema consegue monitorar meu cachorro?</h3>
        <div class="faq-icon">
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
      <div class="faq-answer">
        <p>Infelizmente não 🐶, mas garantimos um ótimo monitoramento de alunos e professores com tecnologia de ponta e relatórios detalhados.</p>
      </div>
    </div>

    <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
      <div class="faq-question">
        <h3>Se a internet cair, perco todos os dados?</h3>
        <div class="faq-icon">
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
      <div class="faq-answer">
        <p>Não! Os dados ficam salvos em servidores seguros com backup automático e sincronizam automaticamente quando a conexão volta. Seus dados estão sempre protegidos.</p>
      </div>
    </div>

    <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
      <div class="faq-question">
        <h3>Como funciona a segurança dos dados?</h3>
        <div class="faq-icon">
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
      <div class="faq-answer">
        <p>Utilizamos criptografia de ponta a ponta e seguimos as melhores práticas de segurança. Todos os dados são protegidos conforme a LGPD.</p>
      </div>
    </div>

    <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
      <div class="faq-question">
        <h3>Posso personalizar os relatórios?</h3>
        <div class="faq-icon">
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
      <div class="faq-answer">
        <p>Sim! Oferecemos relatórios personalizáveis com filtros avançados, gráficos interativos e exportação em diversos formatos (PDF, Excel, CSV).</p>
      </div>
    </div>
  </div>
  </section>


  <section class="section4" id="section4">
    
  <!-- Dashboard de Estatísticas -->

  <div class="dashboard" data-aos="fade-up" data-aos-delay="600">
    
    <!-- Título -->
    <h2 class="dashboard-title">
      Painel de <span class="highlight">Uso</span>
    </h2>

    <!-- Grid de Estatísticas -->
    <div class="stats-grid">
      
      <!-- Card 1 - Escolas -->
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-building"></i>
        </div>
        <div class="stat-content">
          <h3 id="professores" class="stat-number">0</h3>
          <p class="stat-label">Professores</p>
        </div>
      </div>

      <!-- Card 2 - Usuários -->
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-people"></i>
        </div>
        <div class="stat-content">
          <h3 id="alunos" class="stat-number">0</h3>
          <p class="stat-label">Alunos</p>
        </div>
      </div>

      <!-- Card 3 - Acessos -->
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-graph-up"></i>
        </div>
        <div class="stat-content">
          <h3 id="access" class="stat-number">0</h3>
          <p class="stat-label">Acessos Hoje</p>
        </div>
      </div>

    </div>
  </div>

</section>




<section class="section5" id="section5">
  <div class="contact-container">
    <div class="contact-header" data-aos="fade-down">
      <h1>Entre em <span class="highlight">Contato</span></h1>
      <p class="contact-subtitle">
        Tem alguma dúvida ou sugestão? Envie-nos uma mensagem e entraremos<br> 
        em contato o mais breve possível.
      </p>
    </div>

    <!-- Formulário -->
    <div class="contact-form" data-aos="fade-left">
     
        <div class="form-status">
      
        </div>

<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Captura e limpa os dados
    $nome = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $assunto = htmlspecialchars($_POST['assunto']);
    $mensagem = htmlspecialchars($_POST['mensagem']);

    $webhookURL = "https://discord.com/api/webhooks/1426262232211394681/E7M6EPLhd3tKh9hig_OQXrwXLrj6y_vURl61zQx314ybUwVwGWJRC-CJTYoe2wjWp-sy";

    $payload = [
        "content" => "**Nova Mensagem de Contato**\n" .
                     "**Nome:** " . $nome . "\n" .
                     "**Email:** " . $email . "\n" .
                     "**Assunto:** " . $assunto . "\n" .
                     "**Mensagem:** " . $mensagem
    ];

    $ch = curl_init($webhookURL);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $resposta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($codigo == 204) {
        $status = "";
    } else {
        $status = "Erro ao enviar a mensagem.";
    }

    echo $status; // Opcional: Exibe o status para debug ou feedback
}
?>


      <form action="" method="POST" class="form">
        <div class="form-container">
          <div class="form-group">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" placeholder="Seu nome completo" required>
          </div>
          
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="seu.email@exemplo.com" required>
          </div>
        </div>

        <div class="form-group">
          <label for="assunto">Assunto</label>
          <select id="assunto" name="assunto" required>
            <option value="">Selecione um assunto</option>
            <option value="Dúvida sobre o sistema">Dúvida sobre o sistema</option>
            <option value="Suporte técnico">Suporte técnico</option>
            <option value="Informações comerciais">Informações comerciais</option>
            <option value="Sugestão">Sugestão</option>
            <option value="Outro">Outro</option>
          </select>
        </div>

        <div class="form-group">
          <label for="mensagem">Mensagem</label>
          <textarea id="mensagem" name="mensagem" placeholder="Descreva sua dúvida ou sugestão..." rows="5" required></textarea>
        </div>

        <button type="submit" class="submit-btn">
          <span>Enviar Mensagem</span>
          <i class="bi bi-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</section>

<!-- INÍCIO DO FOOTER -->
<footer class="site-footer">

  

  
  <div class="footer-content">
    <div class="footer-links">

      <a href="#section1" class="inicio">Início</a>
      <a href="#section2" class="sobre">Sobre</a>
      <a href="#section-faq" class="servicos">FaQ</a>
      <a href="#section4" class="contato">Dashboard</a>
      <a href="#section5" class="contato">Contato</a>

    </div>
    <div class="footer-social">
      <a href="https://discord.gg/HcNCmWb9"><i class="bi bi-discord"></i></a>
      <a href="https://www.instagram.com/davik.008/"><i class="bi bi-instagram"></i></a>
      <a href="#"><i class="bi bi-twitter"></i></a>
    </div>
    <p class="footer-copyright">
      © 2025  Monitoramento Aurora 
    </p>
  </div>
  

</footer>
<!-- FIM DO FOOTER -->


 




<!-- JS -->
<script src="../assets/js/global/dark-mode.js"></script>
<script src="../assets/js/global/scroll.js"></script>

<script src="../assets/js/index/alertas.js"></script>
<script src="../assets/js/index/dashboard.js"></script>
<script src="../assets/js/index/faq.js"></script>
<script src="../assets/js/index/modal.js"></script>
<script src="../assets/js/index/typing.js"></script>
<script src="../assets/js/index/webhook.js"></script>
<script src="../assets/js/index/words.js"></script>

</body>
</html>
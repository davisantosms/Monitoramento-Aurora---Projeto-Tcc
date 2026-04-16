document.addEventListener("DOMContentLoaded", () => {
  const revelar = ScrollReveal({
    reset: true,
    distance: "60px",
    easing: "ease-out"
  });

  // NAVBAR
  revelar.reveal(".menu li:nth-child(1)", { duration: 900, delay: 100, origin: "right" });
  revelar.reveal(".menu li:nth-child(2)", { duration: 900, delay: 200, origin: "right" });
  revelar.reveal(".menu li:nth-child(3)", { duration: 900, delay: 300, origin: "right" });
  revelar.reveal(".menu li:nth-child(4)", { duration: 900, delay: 400, origin: "right" });
  revelar.reveal(".menu li:nth-child(5)", { duration: 900, delay: 400, origin: "right" });

  revelar.reveal(".menu2 li.login", { duration: 900, delay: 500, origin: "right" });
  revelar.reveal(".menu2 li.cadastro", { duration: 900, delay: 600, origin: "right" });
  revelar.reveal(".menu2 li.theme", { duration: 900, delay: 700, origin: "right" });

  // HERO
  revelar.reveal(".container h1", { duration: 1000, delay: 200, origin: "left" });
  revelar.reveal(".container2", { duration: 1000, delay: 400, origin: "right" });
  revelar.reveal(".btns .btn2", { duration: 1000, delay: 600, origin: "bottom" });
 

  // SECTION 2
  revelar.reveal(".section2 .sobre h1", { duration: 1000, delay: 200, origin: "left" });
  revelar.reveal(".section2 .geral .bloco1", { duration: 1000, delay: 400, origin: "bottom" });
  revelar.reveal(".section2 .geral .bloco2", { duration: 1000, delay: 600, origin: "bottom" });
  revelar.reveal(".section2 .geral .bloco3", { duration: 1000, delay: 800, origin: "bottom" });
  revelar.reveal(".section2 .geral .bloco4", { duration: 1000, delay: 1000, origin: "bottom" });

  // FAQ
  revelar.reveal(".section-faq .faq-header h1", { duration: 1000, delay: 200, origin: "top" });
  revelar.reveal(".section-faq .faq-header p", { duration: 1000, delay: 400, origin: "top" });
  revelar.reveal(".section-faq .faq-item", { duration: 1000, origin: "bottom", interval: 250 });

  // DASHBOARD
  revelar.reveal(".section4 .dashboard-title", { duration: 1000, delay: 200, origin: "top" });
  revelar.reveal(".section4 .stat-card", { duration: 1000, origin: "bottom", interval: 250 });

  // CONTATO
  revelar.reveal(".section5 .contact-header h1", { duration: 1000, delay: 200, origin: "left" });
  revelar.reveal(".section5 .contact-header p", { duration: 1000, delay: 400, origin: "left" });
  revelar.reveal(".section5 .contact-form", { duration: 1000, delay: 600, origin: "right" });

  // FOOTER
  revelar.reveal("footer .footer-content", { duration: 1000, delay: 200, origin: "bottom" });
});

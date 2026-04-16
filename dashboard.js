async function carregarDashboard() {
    try {
        const resposta = await fetch("index.php");
        const dados = await resposta.json();

        const numbers = [
            { element: document.getElementById('professor'), target: dados.professores, suffix: '+' },
            { element: document.getElementById('aluno'), target: dados.alunos, suffix: '+' },
            { element: document.getElementById('access'), target: dados.acessos, suffix: '' }
        ];

        numbers.forEach(({ element, target, suffix }) => {
            if (!element) return;

            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current) + suffix;
            }, 20);
        });

    } catch (erro) {
        console.error("Erro ao carregar dashboard:", erro);
    }
}

const dashboardObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            carregarDashboard();
            dashboardObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

const dashboard = document.querySelector('.dashboard');
if (dashboard) {
    dashboardObserver.observe(dashboard);
}


/* seleciona elemento html com o id dircordForm*/ document.getElementById("discordForm").addEventListener("submit", async function(e) { // 
    e.preventDefault(); // impede recarregar a página


    const nome = document.getElementById("nome").value;
    const email = document.getElementById("email").value;
    const assunto = document.getElementById("assunto").value;
    const mensagem = document.getElementById("mensagem").value;


    const webhookURL = "https://discord.com/api/webhooks/1428561808481845392/6sD_BXh61Rvsk3CezjuSCm_LLVSL4n9xaLDXHa_u29KGEXbLXi3ryHNOlnJKE7Q1pL5d";
 // link do webhook


    const payload = {
        content: `**Nova Mensagem de Contato**\n**Nome:** ${nome}\n**Email:** ${email}\n**Assunto:** ${assunto}\n**Mensagem:** ${mensagem}` 
    }; // contem os dados serao enviados para o webhhook do discord 


    try { // tratar erros que possam ocorrer
        const response = await fetch(webhookURL, { //enviar uma requisiçao para o webhook
            method: "POST", //requisiçao usada para enviar dados
            headers: { "Content-Type": "application/json" }, //define o cabeçalho, informado ao servidor que os dados estao no formato json
            body: JSON.stringify(payload)//converte o objeto em uma string json e envia no corpo da requisiçao
        });


        if (response.ok) {
            alert(" Mensagem enviada com sucesso!");
            this.reset();
        } else {
            alert(" Erro ao enviar a mensagem.");
        }
    } catch (error) { //caso ocorrer algum erro dentro do bloco
        console.error(error);
        alert(" Ocorreu um erro ao enviar a mensagem.");
    }
});



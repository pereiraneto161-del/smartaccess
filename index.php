
<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartAccess | Controle de Acesso</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #0b1120;
    color: #e5e7eb;
    min-height: 100vh;
    overflow-x: hidden;
}

/* CABEÇALHO */

header {
    background: #111c31;
    border-bottom: 1px solid #263650;
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #38bdf8;
}

.logo span {
    color: white;
}

.connection {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.indicator {
    width: 11px;
    height: 11px;
    border-radius: 50%;
    background: #ef4444;
}

.indicator.online {
    background: #22c55e;
    box-shadow: 0 0 10px #22c55e;
}

#connectionText {
    font-size: 14px;
    color: #cbd5e1;
}

button {
    padding: 12px 18px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    font-weight: bold;
    transition: .2s;
}

button:hover {
    opacity: .85;
}

button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.connect-btn {
    background: #0284c7;
    color: white;
}

.disconnect-btn {
    background: #dc2626;
    color: white;
}

.clear-btn {
    background: #334155;
    color: white;
}

/* CONTEÚDO */

main {
    width: 100%;
    max-width: 1250px;
    margin: auto;
    padding: 35px 20px;
}

.welcome {
    margin-bottom: 30px;
}

.welcome h1 {
    font-size: 28px;
    margin-bottom: 10px;
}

.welcome p {
    color: #94a3b8;
    line-height: 1.5;
}

/* INDICADORES */

.cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
    width: 100%;
}

.card {
    background: #111c31;
    border: 1px solid #263650;
    padding: 25px;
    border-radius: 12px;
    min-width: 0;
}

.card p {
    color: #94a3b8;
    margin-bottom: 18px;
    font-size: 16px;
}

.number {
    font-size: 38px;
    font-weight: bold;
}

.green { color: #22c55e; }
.red { color: #ef4444; }
.blue { color: #38bdf8; }

/* PAINÉIS */

.panel {
    background: #111c31;
    border: 1px solid #263650;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 22px;
    min-width: 0;
}

.panel h2 {
    font-size: 20px;
    margin-bottom: 20px;
}

/* STATUS */

.status-box {
    background: #1e293b;
    border-left: 5px solid #64748b;
    border-radius: 8px;
    padding: 20px;
    overflow-wrap: anywhere;
}

.status-box.success {
    border-color: #22c55e;
}

.status-box.error {
    border-color: #ef4444;
}

.status-box h3 {
    margin-bottom: 9px;
    font-size: 20px;
}

.status-box p {
    color: #94a3b8;
    line-height: 1.5;
}

/* BANCO DE DADOS */

.database-status {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #1e293b;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.db-indicator {
    width: 10px;
    height: 10px;
    background: #ef4444;
    border-radius: 50%;
}

.db-indicator.online {
    background: #22c55e;
    box-shadow: 0 0 8px #22c55e;
}

.db-text {
    font-size: 14px;
    color: #cbd5e1;
}

/* TERMINAL */

.panel-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 15px;
}

.panel-actions h2 {
    margin-bottom: 0;
}

.terminal {
    background: #070d18;
    border: 1px solid #263650;
    border-radius: 8px;
    width: 100%;
    height: 330px;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 18px;

    user-select: none;
    -webkit-user-select: none;
}

.log {
    font-family: monospace;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 12px;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
}

.log .time {
    color: #64748b;
}

.log.info {
    color: #38bdf8;
}

.log.success {
    color: #22c55e;
}

.log.error {
    color: #ef4444;
}

.log.normal {
    color: #cbd5e1;
}

/* TABELA */

.table-container {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #263650;
    font-size: 13px;
}

th {
    color: #38bdf8;
    background: #17243a;
}

td {
    color: #cbd5e1;
}

.tag {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: bold;
}

.tag-permitido {
    color: #22c55e;
    background: #153527;
}

.tag-negado {
    color: #ef4444;
    background: #391d26;
}

.tag-digitacao {
    color: #38bdf8;
    background: #142b3b;
}

.tag-outro {
    color: #cbd5e1;
    background: #334155;
}

/* INFORMAÇÕES */

.information {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.info-item {
    background: #1e293b;
    padding: 16px;
    border-radius: 8px;
    color: #cbd5e1;
}

.info-item span {
    color: #38bdf8;
    font-weight: bold;
}

/* RODAPÉ */

footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
    font-size: 13px;
    border-top: 1px solid #263650;
}

/* RESPONSIVIDADE */

@media(max-width: 800px) {

    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media(max-width: 550px) {

    .cards {
        grid-template-columns: 1fr;
    }

    .information {
        grid-template-columns: 1fr;
    }

    main {
        padding: 25px 15px;
    }

    .panel {
        padding: 18px;
    }

    header {
        padding: 20px;
    }

    .connection {
        width: 100%;
    }

    .connection button {
        flex: 1;
    }

}

</style>
</head>

<body>

<header>

    <div class="logo">
        SMART<span>ACCESS</span>
    </div>

    <div class="connection">

        <div class="indicator" id="indicator"></div>

        <span id="connectionText">Desconectado</span>

        <button
            class="connect-btn"
            id="connectBtn"
            onclick="conectarArduino()">
            Conectar Arduino
        </button>

        <button
            class="disconnect-btn"
            id="disconnectBtn"
            onclick="desconectarArduino()"
            style="display:none">
            Desconectar
        </button>

    </div>

</header>

<main>

    <section class="welcome">

        <h1>Painel de Monitoramento</h1>

        <p>
            Monitore os eventos e tentativas de acesso
            do sistema SmartAccess em tempo real.
        </p>

    </section>

    <!-- STATUS DO BANCO -->

    <div class="database-status">

        <div class="db-indicator" id="dbIndicator"></div>

        <span class="db-text" id="dbText">
            Verificando banco de dados...
        </span>

    </div>

    <!-- INDICADORES -->

    <section class="cards">

        <div class="card">
            <p>🔓 Acessos permitidos</p>
            <div class="number green" id="permitidos">0</div>
        </div>

        <div class="card">
            <p>🔒 Acessos negados</p>
            <div class="number red" id="negados">0</div>
        </div>

        <div class="card">
            <p>⌨️ Números registrados</p>
            <div class="number blue" id="digitacoes">0</div>
        </div>

    </section>

    <!-- STATUS -->

    <section class="panel">

        <h2>Status do sistema</h2>

        <div class="status-box" id="statusBox">

            <h3 id="statusTitle">
                Aguardando conexão
            </h3>

            <p id="statusDescription">
                Conecte o Arduino para começar.
            </p>

        </div>

    </section>

    <!-- TERMINAL -->

    <section class="panel">

        <div class="panel-actions">

            <h2>Terminal de eventos</h2>

            <button
                class="clear-btn"
                onclick="limparTerminal()">
                Limpar visualização
            </button>

        </div>

        <div class="terminal" id="terminal">

            <div class="log info">
                [SISTEMA] SmartAccess iniciado.
            </div>

            <div class="log normal">
                Aguardando comunicação...
            </div>

        </div>

    </section>

    <!-- HISTÓRICO -->

    <section class="panel">

        <div class="panel-actions">
            <h2>Histórico de atividades</h2>
        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Evento</th>
                        <th>Descrição</th>
                        <th>Data e horário</th>
                    </tr>
                </thead>

                <tbody id="historico">

                    <tr>
                        <td colspan="4">
                            Carregando histórico...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </section>

    <!-- INFORMAÇÕES -->

    <section class="panel">

        <h2>Informações do sistema</h2>

        <div class="information">

            <div class="info-item">
                Microcontrolador: <span>Arduino Uno</span>
            </div>

            <div class="info-item">
                Comunicação: <span>USB Serial</span>
            </div>

            <div class="info-item">
                Velocidade: <span>9600 baud</span>
            </div>

            <div class="info-item">
                Banco: <span>MySQL</span>
            </div>

            <div class="info-item">
                Servidor: <span>Apache / XAMPP</span>
            </div>

            <div class="info-item">
                Projeto: <span>SmartAccess 4.0</span>
            </div>

        </div>

    </section>

</main>

<footer>
    SMARTACCESS 4.0 | Sistema de Controle e Monitoramento de Acesso
</footer>

<script>

// =====================================
// CONFIGURAÇÕES
// =====================================

const API_SALVAR = "salvar_evento.php";
const API_LISTAR = "listar_evento.php";

let porta = null;
let reader = null;
let leituraAtiva = false;
let leituraPromise = null;

// Evita várias chamadas simultâneas ao banco
let atualizacaoEmAndamento = false;

// =====================================
// TERMINAL
// =====================================

function registrarLog(mensagem, tipo = "normal") {

    const terminal = document.getElementById("terminal");

    const linha = document.createElement("div");

    linha.className = "log " + tipo;

    const horario = new Date().toLocaleTimeString("pt-BR");

    const hora = document.createElement("span");

    hora.className = "time";

    hora.textContent = "[" + horario + "] ";

    linha.appendChild(hora);

    linha.appendChild(
        document.createTextNode(mensagem)
    );

    terminal.appendChild(linha);

    terminal.scrollTop = terminal.scrollHeight;

}

// =====================================
// STATUS
// =====================================

function atualizarStatus(titulo, descricao, tipo = "") {

    document.getElementById("statusTitle").textContent = titulo;

    document.getElementById("statusDescription").textContent = descricao;

    document.getElementById("statusBox").className =
        "status-box " + tipo;

}

// =====================================
// CONEXÃO VISUAL
// =====================================

function atualizarConexao(conectado) {

    document.getElementById("indicator")
        .classList.toggle("online", conectado);

    document.getElementById("connectionText").textContent =
        conectado ? "Arduino conectado" : "Desconectado";

    document.getElementById("connectBtn").style.display =
        conectado ? "none" : "inline-block";

    document.getElementById("disconnectBtn").style.display =
        conectado ? "inline-block" : "none";

}

// =====================================
// STATUS DO BANCO
// =====================================

function atualizarBanco(online, mensagem) {

    document.getElementById("dbIndicator")
        .classList.toggle("online", online);

    document.getElementById("dbText").textContent = mensagem;

}

// =====================================
// CARREGAR DADOS DO MYSQL
// =====================================

async function carregarDados() {

    if (atualizacaoEmAndamento) {
        return;
    }

    atualizacaoEmAndamento = true;

    try {

        const resposta = await fetch(API_LISTAR);

        if (!resposta.ok) {
            throw new Error("Erro HTTP " + resposta.status);
        }

        const dados = await resposta.json();

        if (!dados.sucesso) {
            throw new Error(dados.erro || "Erro no banco.");
        }

        atualizarBanco(
            true,
            "Banco de dados conectado - MySQL"
        );

        // Atualiza indicadores pelo banco
        document.getElementById("permitidos").textContent =
            dados.estatisticas.permitidos;

        document.getElementById("negados").textContent =
            dados.estatisticas.negados;

        document.getElementById("digitacoes").textContent =
            dados.estatisticas.digitacoes;

        // Atualiza a tabela
        const tabela = document.getElementById("historico");

        tabela.innerHTML = "";

        if (dados.eventos.length === 0) {

            tabela.innerHTML = `
                <tr>
                    <td colspan="4">
                        Nenhum evento registrado.
                    </td>
                </tr>
            `;

        } else {

            dados.eventos.forEach(evento => {

                const linha = document.createElement("tr");

                const tdId = document.createElement("td");
                tdId.textContent = evento.id;

                const tdTipo = document.createElement("td");

                const tag = document.createElement("span");

                tag.className = "tag";

                const nomes = {
                    permitido: "Permitido",
                    negado: "Negado",
                    digitacao: "Digitação",
                    inicializacao: "Inicialização",
                    mensagem: "Mensagem"
                };

                tag.textContent =
                    nomes[evento.tipo_evento] || "Outro";

                const classes = {
                    permitido: "tag-permitido",
                    negado: "tag-negado",
                    digitacao: "tag-digitacao"
                };

                tag.classList.add(
                    classes[evento.tipo_evento] || "tag-outro"
                );

                tdTipo.appendChild(tag);

                const tdMensagem = document.createElement("td");
                tdMensagem.textContent = evento.mensagem;

                const tdData = document.createElement("td");
                tdData.textContent = evento.data_hora;

                linha.appendChild(tdId);
                linha.appendChild(tdTipo);
                linha.appendChild(tdMensagem);
                linha.appendChild(tdData);

                tabela.appendChild(linha);

            });

        }

        return dados;

    } catch (erro) {

        atualizarBanco(
            false,
            "Banco de dados indisponível"
        );

        console.error("Erro ao consultar MySQL:", erro);

        registrarLog(
            "Falha ao consultar banco: " + erro.message,
            "error"
        );

    } finally {

        atualizacaoEmAndamento = false;

    }

}

// =====================================
// ENVIAR EVENTO PARA O PHP
// =====================================

async function salvarEvento(mensagem) {

    try {

        const resposta = await fetch(API_SALVAR, {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                mensagem: mensagem
            })

        });

        const dados = await resposta.json();

        if (!resposta.ok || !dados.sucesso) {

            throw new Error(
                dados.erro || "Não foi possível salvar."
            );

        }

        registrarLog(
            "Evento armazenado no MySQL. ID: " + dados.id,
            "success"
        );

        // Atualiza os dados usando o banco
        await carregarDados();

        return true;

    } catch (erro) {

        registrarLog(
            "Erro ao salvar no banco: " + erro.message,
            "error"
        );

        atualizarBanco(
            false,
            "Falha ao armazenar dados no MySQL"
        );

        return false;

    }

}

// =====================================
// PROCESSAR MENSAGENS DO ARDUINO
// =====================================

async function processarMensagem(mensagem) {

    registrarLog(mensagem);

    // SENHA SENDO DIGITADA

    if (mensagem.startsWith("Digitado:")) {

        atualizarStatus(
            "Senha sendo digitada",
            "Uma tecla foi pressionada. Conteúdo protegido."
        );

    }

    // ACESSO PERMITIDO

    else if (mensagem.includes("Senha correta!")) {

        atualizarStatus(
            "ACESSO PERMITIDO",
            "Senha correta! Entrada autorizada.",
            "success"
        );

    }

    // ACESSO NEGADO

    else if (mensagem.includes("Senha incorreta!")) {

        atualizarStatus(
            "ACESSO NEGADO",
            "Senha incorreta! Entrada bloqueada.",
            "error"
        );

    }

    // INICIALIZAÇÃO

    else if (mensagem.includes("SmartAccess pronto!")) {

        atualizarStatus(
            "Sistema pronto",
            "Arduino inicializado e aguardando senha."
        );

    }

    // Envia cada mensagem recebida ao PHP
    await salvarEvento(mensagem);

}

// =====================================
// CONECTAR ARDUINO
// =====================================

async function conectarArduino() {

    if (!("serial" in navigator)) {

        alert(
            "Seu navegador não suporta Web Serial API. " +
            "Utilize Google Chrome ou Microsoft Edge."
        );

        return;

    }

    if (porta) {
        return;
    }

    try {

        registrarLog(
            "Solicitando conexão com Arduino...",
            "info"
        );

        const novaPorta = await navigator.serial.requestPort();

        await novaPorta.open({
            baudRate: 9600
        });

        porta = novaPorta;

        leituraAtiva = true;

        atualizarConexao(true);

        atualizarStatus(
            "Sistema conectado",
            "Recebendo informações do Arduino."
        );

        registrarLog(
            "Arduino conectado com sucesso!",
            "success"
        );

        leituraPromise = lerDados();

    } catch (erro) {

        if (erro.name === "NotFoundError") {

            registrarLog(
                "Conexão cancelada. Nenhuma porta foi selecionada.",
                "info"
            );

            return;

        }

        registrarLog(
            "Erro na conexão: " + erro.message,
            "error"
        );

        atualizarStatus(
            "Falha na conexão",
            "Verifique o cabo USB e a porta COM.",
            "error"
        );

    }

}

// =====================================
// RECEBER DADOS DO ARDUINO
// =====================================

async function lerDados() {

    while (porta && porta.readable && leituraAtiva) {

        reader = porta.readable.getReader();

        try {

            let buffer = "";

            while (leituraAtiva) {

                const resultado = await reader.read();

                if (resultado.done) {
                    break;
                }

                if (resultado.value) {

                    buffer += new TextDecoder().decode(
                        resultado.value
                    );

                    const linhas = buffer.split(/\r?\n/);

                    buffer = linhas.pop();

                    for (const linha of linhas) {

                        const mensagem = linha.trim();

                        if (mensagem !== "") {

                            await processarMensagem(mensagem);

                        }

                    }

                }

            }

        } catch (erro) {

            if (leituraAtiva) {

                registrarLog(
                    "Erro na leitura: " + erro.message,
                    "error"
                );

            }

        } finally {

            reader.releaseLock();

            reader = null;

        }

    }

}

// =====================================
// DESCONECTAR ARDUINO
// =====================================

async function desconectarArduino() {

    const portaAtual = porta;

    if (!portaAtual) {
        return;
    }

    leituraAtiva = false;

    try {

        if (reader) {
            await reader.cancel();
        }

        if (leituraPromise) {
            await leituraPromise;
        }

        await portaAtual.close();

    } catch (erro) {

        console.error(erro);

    }

    porta = null;
    reader = null;
    leituraPromise = null;

    atualizarConexao(false);

    atualizarStatus(
        "Arduino desconectado",
        "Aguardando uma nova conexão."
    );

    registrarLog(
        "Comunicação encerrada.",
        "info"
    );

}

// =====================================
// LIMPAR VISUALIZAÇÃO DO TERMINAL
// =====================================

function limparTerminal() {

    document.getElementById("terminal").innerHTML = "";

    registrarLog(
        "Visualização limpa. O histórico continua salvo no MySQL.",
        "info"
    );

}

// =====================================
// DETECTAR DESCONEXÃO FÍSICA
// =====================================

if ("serial" in navigator) {

    navigator.serial.addEventListener(
        "disconnect",
        evento => {

            if (porta === evento.target) {

                leituraAtiva = false;

                porta = null;
                reader = null;
                leituraPromise = null;

                atualizarConexao(false);

                atualizarStatus(
                    "Arduino desconectado",
                    "A conexão USB foi interrompida.",
                    "error"
                );

                registrarLog(
                    "Arduino desconectado fisicamente.",
                    "error"
                );

            }

        }
    );

}

// =====================================
// INICIALIZAÇÃO DO SITE
// =====================================

async function iniciarSistema() {

    registrarLog(
        "SmartAccess iniciado.",
        "info"
    );

    await carregarDados();

    if (!("serial" in navigator)) {

        atualizarStatus(
            "Navegador incompatível",
            "Utilize Google Chrome ou Microsoft Edge atualizado.",
            "error"
        );

    }

}

iniciarSistema();

</script>

</body>
</html>

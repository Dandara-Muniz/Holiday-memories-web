<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('America/Sao_Paulo');


$hora = date('H');

// Define a saudação com base no horário
if ($hora >= 0 && $hora < 12) {
    $saudacao = "Bom dia";
} elseif ($hora >= 12 && $hora < 18) {
    $saudacao = "Boa tarde";
} else {
    $saudacao = "Boa noite";
}

if (isset($_POST['btnEnviar'])) {
    $_SESSION['nome_usuario'] = htmlspecialchars($_POST['nome']);
    $_SESSION['mostrar_mensagem'] = true;
    
    // Redireciona para si mesmo para "limpar" o envio do formulário
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// 2. LÓGICA DE EXIBIÇÃO
$mensagem = "";
$displayModal = "block"; // Sempre block por padrão ao carregar/atualizar
$displayMensagem = "none";

// Se acabou de ser redirecionado após o envio
if (isset($_SESSION['mostrar_mensagem'])) {
    $nome = $_SESSION['nome_usuario'];
    $mensagem = "<h3>Olá, $nome. $saudacao e bem vindo(a)!</h3>";
    $displayModal = "none";     // Esconde o form só agora
    $displayMensagem = "block"; // Mostra a saudação
    
    // Limpa o aviso para que no próximo F5 o formulário volte
    unset($_SESSION['mostrar_mensagem']); 
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="estilo-ferias.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Férias</title>
</head>

<body>


    <div class="row justify-content-center">
        <div class="modal" id="meuFormulario" style="display: <?php echo $displayModal; ?>;">
            <div class="modal-content">
                <h3>Olá :D Tudo bem?</h3>
                <form method="POST" action="">
                    <input type="text" name="nome" placeholder="Digite seu nome" required>
                    <br><br>
                    <button type="submit" name="btnEnviar">Salvar e Fechar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="mensagem" style="display: <?php echo $displayMensagem; ?>;">
        <div class="modal-content">
            <h1 style="color: black;">
                <?php echo $mensagem; ?>
            </h1>
            <img src="imagens/saudação.png">
        </div>
    </div>

    <div class="d-flex justify-content-center">
        <div id="carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="1500">
            <div class="texto-fixo">
                <h1> MINHAS FÉRIAS </h1>
                <h2> Correção: <i> nossas férias </i></h2>
            </div>


            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active" aria-current="true"
                    aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
            </div>


            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="imagens/isa.jpeg" class="d-block w-100" alt="imagem das férias">
                </div>
                <div class="carousel-item">
                    <img src="imagens/amigos.jpeg" class="d-block w-100" alt="imagem das férias">
                </div>
                <div class="carousel-item">
                    <img src="imagens/noel.jpg" class="d-block w-100" alt="imagem das férias">
                </div>
                <div class="carousel-item">
                    <img src="imagens/cachorro.jpg" class="d-block w-100" alt="imagem das férias">
                </div>
            </div>

        </div>
    </div>


    <div class="row justify-content-center" style="margin-top: 2%;">

        <div class="card border-info mb-3" style="width: 85%;">
            <div class="card-header text-info">Como foram?</div>
            <div class="card-body text-secondary">
                <p class="card-text">
                    Nicollas: Eu comprei um ps5 novo, finalmente, arrumei um estágio levemente interessante de vendas de
                    seguros,sai
                    com uns amigos,
                    participei do protesto do roblox... e, não menos interessante, eu comprei o meu Requiem ;) Eu
                    aprendi que as
                    platinas são os amigos que fazemos pelo caminho (platinei mais 5 jogos no meme). Falando nisso, eu
                    conheci uns gringos mucho loco jogando dying light 2, e me infiltrei em uma comunidade do redit de
                    lol. <br>
                    Dandara: Eu conquistei pela terceira vez o mítico no mobile legends bang bang, maratonei as lives do
                    mount jogando amor doce enquanto realizava o meu projeto pessoal no figma (que futuramente espero
                    que seja meu tcc, se o professor aprovar eu já ter começado sozinha - Sim, professor, você mesmo).
                    Fui a praia um total de duas vezes desde o começo do ano, li uns 9 livros - constando mais de 3.500
                    páginas -, e interagi com um total de três pessoas: Minha mãe, meu gato e o meu namorado.
                </p>
            </div>
        </div>

    </div>

    <h4> Momentos em fotos: </h4>
    <div class="row justify-content-center" style="margin-top: 2%;">

        <div class="col-auto">
            <img src="imagens/cantando.jpeg" class="img-estilizada" alt="caraoke">
        </div>

        <div class="col-auto">
            <img src="imagens/lol.jpeg" class="img-estilizada" alt="Foto com mulher vestida de personagem de lol">
        </div>

        <div class="col-auto">
            <img src="imagens/vestido.jpeg" class="img-estilizada" alt="Vestida de princesa">
        </div>

        <div class="col-auto">
            <img src="imagens/fnaf.jpeg" class="img-estilizada" alt="Filme de fnaf">
        </div>

        <div class="col-auto">
            <img src="imagens/jogo.jpeg" class="img-estilizada" alt="Jogo de fut dos meninos da sala vs o professor">
        </div>

    </div>

    <script>
        setTimeout(function () {

            var efeito = document.getElementById('mensagem');

            if (efeito) {
                mensagem.style.display = 'none';
            }
        }, 2000);
    </script>
</body>

</html>
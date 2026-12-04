<?php
    namespace Blog\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use Blog\Projeto\DAO\Conexao;
    use Blog\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "Preencha os campos!";

    if (isset($_POST['email'], $_POST['senha'])) {
        $mensagem = $consultar->consultarUsuario($conexao, $_POST['email'], $_POST['senha']);
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../css/estilo.css">
</head>
<body>
    <header>
        <div id="logo01">
            <img width="70" height="60" src="../../imagens/logo01.png" alt="logo do site">
        </div>
        <nav>
            <ul>
                <a href="../../index.html"><li class="BOTAO">HOME</li></a>
                <a href="../../devlog.html"><li class="BOTAO">DEVLOG</li></a>
                <a href="../../comunidade.html"><li class="BOTAO">COMUNIDADE</li></a>
            </ul>
        </nav>
    </header>
    <main>
        <article class="info">
            <h2>RESULTADO DO LOGIN</h2>
            <p><?= $mensagem ?></p>
            <br>
            <a href="../../conta.php"><button>Voltar</button></a>
        </article>
    </main>
</body>
</html>
<?php
    namespace Blog\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use Blog\Projeto\DAO\Conexao;
    use Blog\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "";

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header><!--TOPO DO SITE-->
        <div id="logo01">
            <img width="70" height="60" src="imagens/logo01.png" alt="logo do site">
        </div>
         <nav><!--MENU DE NAVEGAÇÃO-->
            <ul>
                <a href="index.html"><li class="BOTAO">HOME</li></a>
                <a href="devlog.html"><li class="BOTAO">DEVLOG</li></a>
                <a href="comunidade.html"><li class="BOTAO">COMUNIDADE</li></a>
            <div>
        </nav>
    </header>
    <article class="info">
            <h2>FAÇA SEU LOGIN</h2>
            <br>
         <div id="formulario">
            <form id="form" method="post" action="ProjetoBlog/Telas/consultarUsuario.php">
                <div>
                    <label for="email">E-MAIL:</label>
                    <input type="email" name="email" id="email" placeholder="Escreva seu e-mail" required>
                </div>
                <div>
                    <label for="senha">Senha: </label>
                    <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required/><br><br>
                </div>
                <input type="submit" value="entrar" id="entrar" class="BOTAO"><br><br>

            </form>
        </div>
        
        <p>Não possui uma conta? <a href="Telas/cadastrarUsuario.php">Cadastre-se!</a></p>
            <?php
                if(isset($_POST['email'])){
                $mensagem = $consultar->consultarUsuario($conexao, $_POST['email'], $_POST['senha']);
                }
            ?>
        </button>
    </form>
    <?php
        if(isset($_POST['email'])){
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <footer><!--RODAPÉ-->
        <figure id="logo">
            <img width="150" height="150" src="imagens/logo.png" alt="Um gato">
        </figure>
        <h3>Sobre nós | Termos de serviço </h3>
        <p>
            Copyright © Academia Interação 2026. Todos os direitos reservados.
        </p>
    </footer>
</body>
</html>
    <button><a href="../../index.html">Voltar</a></button>
</body>
</html>
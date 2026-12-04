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
    <main>
        <br><br>
        <br><br>
        <h1>LOGIN</h1>
        <article class="info">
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
                
                <p>Não possui uma conta? <a href="ProjetoBlog/Telas/cadastrarUsuario.php">Cadastre-se!</a></p>
            </form>
        </div>
        
    </main>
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
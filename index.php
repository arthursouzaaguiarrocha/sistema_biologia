<?php

ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

require 'conexao.php';

session_start();



if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nome = filter_input(INPUT_POST,'nome',FILTER_DEFAULT);
    $senha = filter_input(INPUT_POST,'senha',FILTER_DEFAULT);

    // BUSCAR USUÁRIO

    $sql = "SELECT * FROM login
            WHERE nome = :nome";

    $statement = $pdo->prepare($sql);
    $statement->bindValue(':nome', $nome);
    $statement->execute();
    $usuario = $statement->fetch(PDO::FETCH_ASSOC);

    // VERIFICAR SENHA

    if($usuario){
        if(password_verify($senha, $usuario['senha_hash'])){
            $_SESSION['usuario'] = $usuario['nome'];
            header('Location:sistema.php');
            exit();

        }else{
            $erro = "Senha incorreta";
        }
    }else{
        $erro = "Usuário não encontrado";
    }

}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link rel="stylesheet" href="styles.css">
<title>Login</title>

</head>
<body>

<div class="login-page">

    <div class="login-box">

        <div class="login-header">
            <h1>BioSystem</h1>
            <p>Sistema de monitoramento biológico</p>
        </div>

        <?php if(isset($erro)): ?>

            <div class="erro">
                <?= $erro ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="input-box">

                <label>Usuário</label>

                <input 
                    type="text"
                    name="nome"
                    placeholder="Digite seu usuário"
                    required
                >

            </div>

            <div class="input-box">

                <label>Senha</label>

                <input 
                    type="password"
                    name="senha"
                    placeholder="Digite sua senha"
                    required
                >

            </div>

            <button type="submit">
                Entrar
            </button>

        </form>

        <div class="login-footer">

            Não possui conta?

            <a href="cadastro.php">
                Criar conta
            </a>

        </div>

    </div>

</div>

</body>
</html>
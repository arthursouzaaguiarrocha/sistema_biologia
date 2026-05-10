<?php

require 'conexao.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nome = filter_input(INPUT_POST,'nome',FILTER_DEFAULT);

    $senha = filter_input(INPUT_POST,'senha',FILTER_DEFAULT);

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    try{

        $sql = "INSERT INTO login(nome, senha_hash)
                VALUES(:nome, :senha_hash)";

        $statement = $pdo->prepare($sql);

        $statement->bindValue(':nome', $nome);

        $statement->bindValue(':senha_hash', $senhaHash);

        $statement->execute();

        echo "Usuário cadastrado!";
        
        header('Location:index.php');
        exit();

    }catch(PDOException $e){

        echo $e->getMessage();

    }

}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="styles.css">
  <title>Login</title>
  
</head>
<body>

  <div class="login-page">

    <div class="login-box cadastro-box">

        <div class="login-header">
            <h1>Criar Conta</h1>
            <p>Cadastro de pesquisadores</p>
        </div>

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
                Cadastrar
            </button>

        </form>

        <div class="login-footer">

            Já possui conta?

            <a href="index.php">
                Entrar
            </a>

        </div>

    </div>

</div>

</body>
</html>
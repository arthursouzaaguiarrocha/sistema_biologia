<?php

require 'conexao.php';


$id = $_GET['id'];


// CADASTRAR ESPÉCIE

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $armadilha1 = $_POST['armadilha1'];
    $armadilha2 = $_POST['armadilha2'];


    $sql = "INSERT INTO registros (dia_id, nome, armadilha1, armadilha2) VALUES (:dia_id, :nome, :armadilha1, :armadilha2)";

    $statement = $pdo->prepare($sql);
    $statement->bindValue(':dia_id', $id);
    $statement->bindValue(':nome', $nome);
    $statement->bindValue(':armadilha1', $armadilha1);
    $statement->bindValue(':armadilha2', $armadilha2);
    $statement->execute();

    header("Location:dia.php?id=$id");
    exit();
}


// LISTAR REGISTROS

$sql = "SELECT * FROM registros
        WHERE dia_id = :id";

$statement = $pdo->prepare($sql);
$statement->bindValue(':id', $id);
$statement->execute();
$dados = $statement->fetchAll(PDO::FETCH_ASSOC);

// DELETAR REGISTRO
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $pdo->prepare("DELETE FROM registros WHERE id=?")->execute([$id]);
    header("Location:dia.php?id=$id");
    exit;
}

//quantidades

$totalA1 = 0;
$totalA2 = 0;

$valores = [];

foreach ($dados as $dado) {

    $a1 = (int)$dado['armadilha1'];
    $a2 = (int)$dado['armadilha2'];

    $totalA1 += $a1;
    $totalA2 += $a2;

    $valores[] = $a1;
    $valores[] = $a2;
}

$totalDia = $totalA1 + $totalA2;

$media = 0;

if (count($valores) > 0) {

    $media = array_sum($valores) / count($valores);
}

// DESVIO PADRÃO

$desvio = 0;

if (count($valores) > 0) {

    $variancia = 0;

    foreach ($valores as $valor) {

        $variancia += pow($valor - $media, 2);
    }

    $variancia /= count($valores);

    $desvio = sqrt($variancia);
}

?>

<!DOCTYPE html>
<link rel="stylesheet" href="styles.css">
<html>

<head>
    <title>Dia</title>
</head>

<body>
    <div class="container">

        <div class="topo">

            <div class="titulo">
                <h1>Registro das Espécies</h1>
                <p>Controle das armadilhas do dia</p>
            </div>

            <a class="btn" href="sistema.php">
                Voltar
            </a>

        </div>


        <div class="form-box">

            <form method="POST" enctype="multipart/form-data">

                <input type="text" name="nome" placeholder="Espécie">

                <input type="number" name="armadilha1" placeholder="Armadilha 1">

                <input type="number" name="armadilha2" placeholder="Armadilha 2">

                <input type="file" name="imagem">

                <button type="submit">
                    Salvar
                </button>

            </form>

        </div>


        <div class="table-box">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Espécie</th>
                    <th>A1</th>
                    <th>A2</th>
                    <th>Imagem</th>
                    <th>Ações</th>
                </tr>

                <?php foreach ($dados as $dado): ?>

                    <tr>

                        <td><?= $dado['id'] ?></td>

                        <td><?= $dado['nome'] ?></td>

                        <td><?= $dado['armadilha1'] ?></td>

                        <td><?= $dado['armadilha2'] ?></td>

                        <td>

                            <?php if ($dado['imagem']): ?>

                                <img
                                    src="uploads/<?= $dado['imagem'] ?>"
                                    width="80">

                            <?php endif; ?>

                        </td>

                        <td>

                            <a
                                class="btn btn-danger"
                                href="?excluir=<?= $dado['id'] ?>">
                                Excluir
                            </a>

                            <br><br>

                            <a class="btn"
                                href="uploads/<?= $dado['imagem'] ?>"
                                download>
                                Baixar
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

            <div class="table-box" style="margin-top:30px;">

                <table>

                    <tr>
                        <th>Total por Armadilha</th>
                        <th>Total por Dia de Coleta</th>
                        <th>Média</th>
                        <th>Desvio Padrão</th>
                    </tr>

                    <tr>
                        <td>
                            A1: <?= $totalA1 ?><br>
                            A2: <?= $totalA2 ?>
                        </td>

                        <td>
                            <?= $totalDia ?>
                        </td>

                        <td>
                            <?= number_format($media, 2, ',', '.') ?>
                        </td>

                        <td>
                            <?= number_format($desvio, 2, ',', '.') ?>
                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</html>
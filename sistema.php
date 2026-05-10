<?php

require 'conexao.php';
session_start();
// CRIAR DIA

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $sql = "INSERT INTO dias(nome) VALUES (:nome)";
    $statement = $pdo->prepare($sql);
    $statement->bindValue(':nome', $nome);
    $statement->execute();
    header("Location:sistema.php");
    exit;
}

// EXCLUIR DIA

if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $pdo->prepare("DELETE FROM registros WHERE dia_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM dias WHERE id=?")->execute([$id]);
    header("Location:sistema.php");
    exit;
}

// LISTAR DIAS COM ESTATÍSTICAS

$sql = "SELECT 
            d.id,
            d.nome,
            COUNT(r.id) AS total_registros,
            COALESCE(SUM(r.armadilha1 + r.armadilha2), 0) AS total,
            COALESCE(AVG((r.armadilha1 + r.armadilha2) / 2.0), 0) AS media,
            COALESCE(STD(r.armadilha1), 0) AS desvio_a1,
            COALESCE(STD(r.armadilha2), 0) AS desvio_a2
        FROM dias d
        LEFT JOIN registros r ON r.dia_id = d.id
        GROUP BY d.id, d.nome
        ORDER BY d.id";

$statement = $pdo->prepare($sql);
$statement->execute();
$dias = $statement->fetchAll(PDO::FETCH_ASSOC);

// Calcular desvio padrão combinado (A1 e A2 como valores individuais) em PHP

foreach ($dias as &$dia) {

    $sqlValores = "SELECT armadilha1, armadilha2 FROM registros WHERE dia_id = :id";
    $st = $pdo->prepare($sqlValores);
    $st->bindValue(':id', $dia['id']);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    $valores = [];
    foreach ($rows as $row) {
        $valores[] = (float)$row['armadilha1'];
        $valores[] = (float)$row['armadilha2'];
    }

    $n = count($valores);
    $dia['total_capturas'] = array_sum($valores);

    if ($n > 0) {
        $media = array_sum($valores) / $n;
        $dia['media_real'] = $media;
        $variancia = array_sum(array_map(fn($v) => pow($v - $media, 2), $valores)) / $n;
        $dia['desvio'] = sqrt($variancia);
    } else {
        $dia['media_real'] = 0;
        $dia['desvio'] = 0;
    }
}
unset($dia);

// ESTATÍSTICAS GLOBAIS (todos os dias)

$sqlGlobal = "SELECT armadilha1, armadilha2 FROM registros";
$stGlobal = $pdo->prepare($sqlGlobal);
$stGlobal->execute();
$rowsGlobal = $stGlobal->fetchAll(PDO::FETCH_ASSOC);

$valoresGlobal = [];
$totalEspecies = 0;

foreach ($rowsGlobal as $row) {
    $valoresGlobal[] = (float)$row['armadilha1'];
    $valoresGlobal[] = (float)$row['armadilha2'];
    $totalEspecies++;
}

$nG          = count($valoresGlobal);
$totalGlobal = array_sum($valoresGlobal);

if ($nG > 0) {
    $mediaGlobal  = $totalGlobal / $nG;
    $varG         = array_sum(array_map(fn($v) => pow($v - $mediaGlobal, 2), $valoresGlobal)) / $nG;
    $desvioGlobal = sqrt($varG);
} else {
    $mediaGlobal  = 0;
    $desvioGlobal = 0;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Dias de Coleta</title>
</head>

<body>
    <div class="container">

        <div class="topo">
            <div class="titulo">
                <h1>Pesquisa Biológica</h1>
                <p>Gerenciamento dos dias de coleta</p>
            </div>
            <a href="logout.php" class="btn btn-danger">Sair</a>
        </div>

        <div class="form-box">
            <form method="POST">
                <input
                    type="text"
                    name="nome"
                    placeholder="Nome do dia"
                    required>
                <button type="submit">Criar Dia</button>
            </form>
        </div>

        <?php if ($nG > 0): ?>
            <div class="dashboard">

                <div class="dash-stat">
                    <span class="dash-label">Total de capturas</span>
                    <span class="dash-value"><?= (int)$totalGlobal ?></span>
                    <span class="dash-sub"><?= $totalEspecies ?> registros em <?= count($dias) ?> dia<?= count($dias) != 1 ? 's' : '' ?></span>
                </div>

                <div class="dash-stat">
                    <span class="dash-label">Média geral</span>
                    <span class="dash-value"><?= number_format($mediaGlobal, 2, ',', '.') ?></span>
                    <span class="dash-sub">por armadilha / registro</span>
                </div>

                <div class="dash-stat">
                    <span class="dash-label">Desvio padrão</span>
                    <span class="dash-value"><?= number_format($desvioGlobal, 2, ',', '.') ?></span>
                    <span class="dash-sub">dispersão geral das capturas</span>
                </div>

            </div>
        <?php endif; ?>

        <div class="grid">

            <?php foreach ($dias as $dia): ?>

                <div class="card">

                    <h2><?= htmlspecialchars($dia['nome']) ?></h2>



                    <div class="card-acoes">

                        <a class="btn" href="dia.php?id=<?= $dia['id'] ?>">
                            Abrir
                        </a>

                        <a class="btn btn-danger" href="?excluir=<?= $dia['id'] ?>">
                            Excluir
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</body>
<footer>
    <p>&copy Criado por Arthur Souza</p>
</footer>
</html>
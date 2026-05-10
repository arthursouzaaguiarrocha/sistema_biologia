<?php

require 'conexao.php';

$id = $_GET['id'] ?? null;

if(!$id){
    die('Registro não encontrado');
}


// UPLOAD

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0){

        $pasta = 'uploads/';

        if(!is_dir($pasta)){
            mkdir($pasta, 0777, true);
        }

        $nomeImagem = time() . '_' . $_FILES['imagem']['name'];

        move_uploaded_file(
            $_FILES['imagem']['tmp_name'],
            $pasta . $nomeImagem
        );

        // SALVAR NO BANCO

        $sql = "UPDATE registros SET imagem = :imagem WHERE id = :id";

        $statement = $pdo->prepare($sql);
        $statement->bindValue(':imagem', $nomeImagem);
        $statement->bindValue(':id', $id);
        $statement->execute();

        echo "Imagem enviada com sucesso!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload</title>
</head>
<body>

<h2>Enviar Foto</h2>

<form method="POST" enctype="multipart/form-data">

    <input 
        type="file"
        name="imagem"
    >

    <button type="submit">
        Enviar
    </button>

</form>

</body>
</html>
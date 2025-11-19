<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $descricao = $_POST['descricao'];

    // upload da imagem
    $imagem = $_FILES['imagem']['name'];
    $tmp = $_FILES['imagem']['tmp_name'];

    if (!empty($imagem)) {
        move_uploaded_file($tmp, "uploads/" . $imagem);
    } else {
        $imagem = ""; // caso não envie imagem
    }

    $stmt = $conexao->prepare("INSERT INTO produtos (nome, idade, descricao, imagem, data_cadastro) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("siss", $nome, $idade, $descricao, $imagem);

    if ($stmt->execute()) {
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Erro ao cadastrar o pet!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pet</title>
    <link rel="stylesheet" href="estilo.css">
    <script src="js/validacao.js"></script>
</head>
<body>

<header>
    <h1>Cadastrar Novo Pet</h1>
    <a href="painel.php" class="voltar">Voltar</a>
</header>

<main class="formulario">

    <?php if (isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>

    <form method="POST" enctype="multipart/form-data" onsubmit="return validarPet()">

        <label>Nome do Pet:</label>
        <input type="text" name="nome" id="nome" required>

        <label>Idade (anos):</label>
        <input type="number" name="idade" id="idade" required>

        <label>Descrição:</label>
        <textarea name="descricao" id="descricao" rows="4" required></textarea>

        <label>Foto do Pet:</label>
        <input type="file" name="imagem" accept="image/*">

        <button type="submit">Cadastrar Pet</button>

    </form>

</main>

</body>
</html>

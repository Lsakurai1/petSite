<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
include('conexao.php');

if (!isset($_GET['id'])) {
    die("Pet não encontrado.");
}

$id = intval($_GET['id']);
$resultado = $conexao->query("SELECT * FROM produtos WHERE id = $id");

if ($resultado->num_rows == 0) {
    die("Pet não encontrado.");
}

$produto = $resultado->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $descricao = $_POST['descricao'];

    // Se o usuário enviar uma nova imagem
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = $_FILES['imagem']['name'];
        $tmp = $_FILES['imagem']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $imagem);
    } else {
        $imagem = $produto['imagem']; // mantém a imagem antiga
    }

    // ATUALIZA USANDO IDADE NO LUGAR DE PREÇO
    $stmt = $conexao->prepare("UPDATE produtos SET nome=?, idade=?, descricao=?, imagem=? WHERE id=?");
    $stmt->bind_param("sisss", $nome, $idade, $descricao, $imagem, $id);

    if ($stmt->execute()) {
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Erro ao atualizar pet!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Pet</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
    <h1>Editar Pet</h1>
    <a href="painel.php" class="voltar">Voltar</a>
</header>

<main class="formulario">
    <?php if (isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>

    <form method="POST" enctype="multipart/form-data" onsubmit="return validarPet()">
        
        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

        <label>Idade (anos):</label>
        <input type="number" name="idade" value="<?= htmlspecialchars($produto['idade']) ?>" required>

        <label>Descrição:</label>
        <textarea name="descricao" rows="4"><?= htmlspecialchars($produto['descricao']) ?></textarea>

        <label>Imagem atual:</label><br>
        <img src="uploads/<?= htmlspecialchars($produto['imagem']) ?>" width="120"><br><br>

        <label>Nova imagem (opcional):</label>
        <input type="file" name="imagem">

        <button type="submit">Salvar alterações</button>
    </form>
</main>

</body>
</html>

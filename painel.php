<?php
session_start();

// se o usuário não estiver logado, ele redireciona
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include('conexao.php');

// testa se a conexão deu certo
if (!$conexao) {
    die("Erro na conexão com o banco de dados.");
}

// executa a consulta
$sql = "SELECT * FROM produtos ORDER BY data_cadastro DESC";
$resultado = $conexao->query($sql);

// verifica se a consulta deu erro
if (!$resultado) {
    die("Erro ao executar a consulta: " . $conexao->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Painel de Pets</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
    <h1>Painel de Pets</h1>
    <a href="logout.php">Sair</a>
</header>

<main>

<div class="novo-produto-container">
    <a href="cadastrar.php" class="btn-novo">+ Novo Pet 🦴</a>
</div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Idade</th>
            <th>Imagem</th>
            <th>Ações</th>
        </tr>

        <?php while ($row = $resultado->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nome'] ?></td>
                <td><?= $row['idade'] ?> anos</td>
                <td><img src="uploads/<?= $row['imagem'] ?>" width="60"></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>">Editar</a> |
                    <a href="excluir.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este pet?')">Excluir</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</main>

</body>
</html>


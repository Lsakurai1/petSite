<?php
session_start();
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Debug opcional: veja o hash
        // echo "<pre>"; print_r($usuario); echo "</pre>";

        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            header("Location: painel.php");
            exit;
        } else {
            $erro = "❌ Senha incorreta!";
        }
    } else {
        $erro = "❌ Usuário não encontrado!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="estilo.css">
    <script src="validacao.js"></script>

</head>
<body>
    <h1>Login</h1>
    <?php if (isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>
    <form method="POST" action="" onsubmit="return validarLogin()">
        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Senha:</label>
        <input type="password" name="senha" required><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>

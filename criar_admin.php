<?php
include('conexao.php');

$nome  = "Administrador";
$email = "admin@email.com";
$senha = "123456";

// Tira o usuário antigo se tiver
$conexao->query("DELETE FROM usuarios WHERE email = '$email'");

// Cria hash local
$hash = password_hash($senha, PASSWORD_DEFAULT);

// Insere novo usuário
$stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $hash);

if ($stmt->execute()) {
    echo "✅ Usuário criado com sucesso!<br>";
    echo "Email: $email<br>Senha: $senha<br>";
    echo "Hash salvo: <pre>$hash</pre>";
} else {
    echo "❌ Erro: " . $stmt->error;
}
?>

<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: painel.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conexao->prepare("SELECT imagem FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    header("Location: painel.php");
    exit;
}

$produto = $res->fetch_assoc();
$imagem = $produto['imagem'];

$stmt = $conexao->prepare("DELETE FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

if (!empty($imagem) && file_exists("uploads/$imagem")) {
    unlink("uploads/$imagem");
}

header("Location: painel.php");
exit;
?>

<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/conexao.php';

$id = intval($_GET["id"] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE tarefas SET status = 'concluida' WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;

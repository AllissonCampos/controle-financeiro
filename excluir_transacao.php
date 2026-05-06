<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
requireLogin();

$usuario_id = getLoggedUserId();
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM transacoes WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $usuario_id]);
}

header('Location: transacoes.php?msg=excluida');
exit;

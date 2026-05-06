<?php require_once __DIR__ . '/../config/session.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle Financeiro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if (isLoggedIn()): ?>
<nav class="navbar">
    <div class="navbar-brand">
        <a href="index.php">Controle Financeiro</a>
    </div>
    <ul class="navbar-menu">
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="transacoes.php">Transacoes</a></li>
        <li><a href="nova_transacao.php">Nova Transacao</a></li>
    </ul>
    <div class="navbar-user">
        <span>Ola, <?php echo htmlspecialchars(getLoggedUserName()); ?></span>
        <a href="logout.php" class="btn btn-logout">Sair</a>
    </div>
</nav>
<?php endif; ?>
<main class="container">

<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
requireLogin();

$usuario_id = getLoggedUserId();

// Total receitas
$stmt = $pdo->prepare('SELECT COALESCE(SUM(valor), 0) AS total FROM transacoes WHERE usuario_id = ? AND tipo = "receita"');
$stmt->execute([$usuario_id]);
$total_receitas = $stmt->fetch()['total'];

// Total despesas
$stmt = $pdo->prepare('SELECT COALESCE(SUM(valor), 0) AS total FROM transacoes WHERE usuario_id = ? AND tipo = "despesa"');
$stmt->execute([$usuario_id]);
$total_despesas = $stmt->fetch()['total'];

$saldo = $total_receitas - $total_despesas;

// Ultimas transacoes
$stmt = $pdo->prepare('SELECT * FROM transacoes WHERE usuario_id = ? ORDER BY data_transacao DESC, id DESC LIMIT 5');
$stmt->execute([$usuario_id]);
$ultimas_transacoes = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<h2>Dashboard</h2>

<div class="cards-resumo">
    <div class="card card-receita">
        <h3>Receitas</h3>
        <p class="valor">R$ <?php echo number_format($total_receitas, 2, ',', '.'); ?></p>
    </div>
    <div class="card card-despesa">
        <h3>Despesas</h3>
        <p class="valor">R$ <?php echo number_format($total_despesas, 2, ',', '.'); ?></p>
    </div>
    <div class="card card-saldo <?php echo $saldo >= 0 ? 'positivo' : 'negativo'; ?>">
        <h3>Saldo</h3>
        <p class="valor">R$ <?php echo number_format($saldo, 2, ',', '.'); ?></p>
    </div>
</div>

<div class="section">
    <div class="section-header">
        <h3>Ultimas Transacoes</h3>
        <a href="transacoes.php" class="btn btn-secondary">Ver todas</a>
    </div>

    <?php if (empty($ultimas_transacoes)): ?>
        <p class="empty-message">Nenhuma transacao registrada ainda.
            <a href="nova_transacao.php">Adicione sua primeira transacao</a>.
        </p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Descricao</th>
                    <th>Categoria</th>
                    <th>Tipo</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ultimas_transacoes as $t): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($t['data_transacao'])); ?></td>
                    <td><?php echo htmlspecialchars($t['descricao']); ?></td>
                    <td><?php echo htmlspecialchars($t['categoria'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $t['tipo']; ?>">
                            <?php echo ucfirst($t['tipo']); ?>
                        </span>
                    </td>
                    <td class="valor-<?php echo $t['tipo']; ?>">
                        R$ <?php echo number_format($t['valor'], 2, ',', '.'); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

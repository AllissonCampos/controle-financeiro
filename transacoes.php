<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
requireLogin();

$usuario_id = getLoggedUserId();

// Filtros
$filtro_tipo = $_GET['tipo'] ?? '';
$filtro_categoria = $_GET['categoria'] ?? '';

$sql = 'SELECT * FROM transacoes WHERE usuario_id = ?';
$params = [$usuario_id];

if ($filtro_tipo === 'receita' || $filtro_tipo === 'despesa') {
    $sql .= ' AND tipo = ?';
    $params[] = $filtro_tipo;
}

if (!empty($filtro_categoria)) {
    $sql .= ' AND categoria LIKE ?';
    $params[] = '%' . $filtro_categoria . '%';
}

$sql .= ' ORDER BY data_transacao DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transacoes = $stmt->fetchAll();

// Categorias para filtro
$stmt = $pdo->prepare('SELECT DISTINCT categoria FROM transacoes WHERE usuario_id = ? AND categoria IS NOT NULL ORDER BY categoria');
$stmt->execute([$usuario_id]);
$categorias = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Mensagem de sucesso
$mensagem = $_GET['msg'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

<div class="section-header">
    <h2>Transacoes</h2>
    <a href="nova_transacao.php" class="btn btn-primary">Nova Transacao</a>
</div>

<?php if ($mensagem === 'criada'): ?>
    <div class="alert alert-success">Transacao criada com sucesso!</div>
<?php elseif ($mensagem === 'atualizada'): ?>
    <div class="alert alert-success">Transacao atualizada com sucesso!</div>
<?php elseif ($mensagem === 'excluida'): ?>
    <div class="alert alert-success">Transacao excluida com sucesso!</div>
<?php endif; ?>

<form method="GET" class="filtros">
    <div class="form-group-inline">
        <select name="tipo">
            <option value="">Todos os tipos</option>
            <option value="receita" <?php echo $filtro_tipo === 'receita' ? 'selected' : ''; ?>>Receita</option>
            <option value="despesa" <?php echo $filtro_tipo === 'despesa' ? 'selected' : ''; ?>>Despesa</option>
        </select>

        <select name="categoria">
            <option value="">Todas as categorias</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>"
                    <?php echo $filtro_categoria === $cat ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-secondary">Filtrar</button>
    </div>
</form>

<?php if (empty($transacoes)): ?>
    <p class="empty-message">Nenhuma transacao encontrada.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Data</th>
                <th>Descricao</th>
                <th>Categoria</th>
                <th>Tipo</th>
                <th>Valor</th>
                <th>Acoes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transacoes as $t): ?>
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
                <td class="acoes">
                    <a href="editar_transacao.php?id=<?php echo $t['id']; ?>" class="btn btn-small btn-edit">Editar</a>
                    <a href="excluir_transacao.php?id=<?php echo $t['id']; ?>"
                       class="btn btn-small btn-delete"
                       onclick="return confirm('Tem certeza que deseja excluir esta transacao?');">
                        Excluir
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

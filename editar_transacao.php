<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
requireLogin();

$usuario_id = getLoggedUserId();
$id = (int) ($_GET['id'] ?? 0);

// Buscar transacao
$stmt = $pdo->prepare('SELECT * FROM transacoes WHERE id = ? AND usuario_id = ?');
$stmt->execute([$id, $usuario_id]);
$transacao = $stmt->fetch();

if (!$transacao) {
    header('Location: transacoes.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $descricao = trim($_POST['descricao'] ?? '');
    $valor = $_POST['valor'] ?? '';
    $data_transacao = $_POST['data_transacao'] ?? '';
    $categoria = trim($_POST['categoria'] ?? '');

    if (empty($tipo) || empty($descricao) || empty($valor) || empty($data_transacao)) {
        $erro = 'Preencha todos os campos obrigatorios.';
    } elseif (!in_array($tipo, ['receita', 'despesa'])) {
        $erro = 'Tipo invalido.';
    } elseif ((float) $valor <= 0) {
        $erro = 'O valor deve ser maior que zero.';
    } else {
        $stmt = $pdo->prepare(
            'UPDATE transacoes SET tipo = ?, descricao = ?, valor = ?, data_transacao = ?, categoria = ?
             WHERE id = ? AND usuario_id = ?'
        );
        $stmt->execute([
            $tipo,
            $descricao,
            (float) $valor,
            $data_transacao,
            $categoria ?: null,
            $id,
            $usuario_id,
        ]);
        header('Location: transacoes.php?msg=atualizada');
        exit;
    }
} else {
    $tipo = $transacao['tipo'];
    $descricao = $transacao['descricao'];
    $valor = $transacao['valor'];
    $data_transacao = $transacao['data_transacao'];
    $categoria = $transacao['categoria'];
}

require_once __DIR__ . '/includes/header.php';
?>

<h2>Editar Transacao</h2>

<?php if ($erro): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
<?php endif; ?>

<form method="POST" class="form-transacao">
    <div class="form-group">
        <label for="tipo">Tipo *</label>
        <select id="tipo" name="tipo" required>
            <option value="">Selecione</option>
            <option value="receita" <?php echo $tipo === 'receita' ? 'selected' : ''; ?>>Receita</option>
            <option value="despesa" <?php echo $tipo === 'despesa' ? 'selected' : ''; ?>>Despesa</option>
        </select>
    </div>

    <div class="form-group">
        <label for="descricao">Descricao *</label>
        <input type="text" id="descricao" name="descricao" required
               value="<?php echo htmlspecialchars($descricao); ?>">
    </div>

    <div class="form-group">
        <label for="valor">Valor (R$) *</label>
        <input type="number" id="valor" name="valor" step="0.01" min="0.01" required
               value="<?php echo htmlspecialchars($valor); ?>">
    </div>

    <div class="form-group">
        <label for="data_transacao">Data *</label>
        <input type="date" id="data_transacao" name="data_transacao" required
               value="<?php echo htmlspecialchars($data_transacao); ?>">
    </div>

    <div class="form-group">
        <label for="categoria">Categoria</label>
        <input type="text" id="categoria" name="categoria"
               value="<?php echo htmlspecialchars($categoria ?? ''); ?>">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="transacoes.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

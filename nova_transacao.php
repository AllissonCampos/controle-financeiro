<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
requireLogin();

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
            'INSERT INTO transacoes (usuario_id, tipo, descricao, valor, data_transacao, categoria)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            getLoggedUserId(),
            $tipo,
            $descricao,
            (float) $valor,
            $data_transacao,
            $categoria ?: null,
        ]);
        header('Location: transacoes.php?msg=criada');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h2>Nova Transacao</h2>

<?php if ($erro): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
<?php endif; ?>

<form method="POST" class="form-transacao">
    <div class="form-group">
        <label for="tipo">Tipo *</label>
        <select id="tipo" name="tipo" required>
            <option value="">Selecione</option>
            <option value="receita" <?php echo ($tipo ?? '') === 'receita' ? 'selected' : ''; ?>>Receita</option>
            <option value="despesa" <?php echo ($tipo ?? '') === 'despesa' ? 'selected' : ''; ?>>Despesa</option>
        </select>
    </div>

    <div class="form-group">
        <label for="descricao">Descricao *</label>
        <input type="text" id="descricao" name="descricao" required
               value="<?php echo htmlspecialchars($descricao ?? ''); ?>"
               placeholder="Ex: Salario, Aluguel, Supermercado...">
    </div>

    <div class="form-group">
        <label for="valor">Valor (R$) *</label>
        <input type="number" id="valor" name="valor" step="0.01" min="0.01" required
               value="<?php echo htmlspecialchars($valor ?? ''); ?>"
               placeholder="0,00">
    </div>

    <div class="form-group">
        <label for="data_transacao">Data *</label>
        <input type="date" id="data_transacao" name="data_transacao" required
               value="<?php echo htmlspecialchars($data_transacao ?? date('Y-m-d')); ?>">
    </div>

    <div class="form-group">
        <label for="categoria">Categoria</label>
        <input type="text" id="categoria" name="categoria"
               value="<?php echo htmlspecialchars($categoria ?? ''); ?>"
               placeholder="Ex: Alimentacao, Transporte, Lazer...">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="transacoes.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

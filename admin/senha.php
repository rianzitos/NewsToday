<?php
/*
 * Alterar a senha do administrador logado.
 */
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
exigir_login();

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $atual    = isset($_POST['atual']) ? (string) $_POST['atual'] : '';
    $nova     = isset($_POST['nova']) ? (string) $_POST['nova'] : '';
    $confirma = isset($_POST['confirma']) ? (string) $_POST['confirma'] : '';

    $stmt = db()->prepare('SELECT senha_hash FROM usuarios WHERE id = ?');
    $stmt->execute([admin_logado()['id']]);
    $hash = $stmt->fetchColumn();

    if (!csrf_valido()) {
        $erros[] = 'Sessão expirada. Tente novamente.';
    } elseif (!$hash || !password_verify($atual, $hash)) {
        $erros[] = 'A senha atual está incorreta.';
    } elseif (strlen($nova) < 8) {
        $erros[] = 'A nova senha precisa ter pelo menos 8 caracteres.';
    } elseif ($nova !== $confirma) {
        $erros[] = 'A confirmação não é igual à nova senha.';
    } else {
        db()->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?')
            ->execute([password_hash($nova, PASSWORD_DEFAULT), admin_logado()['id']]);
        flash('ok', 'Senha alterada com sucesso!');
        redirecionar('index.php');
    }
}

$tituloPagina = 'Alterar senha';
$abaAtiva = 'senha';
require __DIR__ . '/../includes/admin_header.php';
?>

        <div class="adminTopo">
            <div>
                <h1>Alterar senha</h1>
                <p>Usuário: <strong><?= e(admin_logado()['usuario']) ?></strong></p>
            </div>
        </div>

        <?php foreach ($erros as $erro): ?>
            <div class="alerta erro"><i class="bi bi-exclamation-triangle-fill"></i> <?= e($erro) ?></div>
        <?php endforeach; ?>

        <form class="cartao formEstreito" method="post">
            <?= csrf_campo() ?>
            <label class="campo"><span>Senha atual</span><input type="password" name="atual" autocomplete="current-password" required></label>
            <label class="campo"><span>Nova senha</span><input type="password" name="nova" minlength="8" autocomplete="new-password" required></label>
            <label class="campo"><span>Confirmar nova senha</span><input type="password" name="confirma" minlength="8" autocomplete="new-password" required></label>
            <div class="formBotoes">
                <a class="botaoClaro" href="index.php">Cancelar</a>
                <button class="botaoAzul" type="submit"><i class="bi bi-check-lg"></i> Salvar nova senha</button>
            </div>
        </form>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

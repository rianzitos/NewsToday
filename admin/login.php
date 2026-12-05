<?php
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';

if (admin_logado()) {
    redirecionar('index.php');
}

$erro = null;
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? (string) $_POST['usuario'] : '';
    $senha   = isset($_POST['senha']) ? (string) $_POST['senha'] : '';

    if (!csrf_valido()) {
        $erro = 'Sessão expirada. Recarregue a página e tente novamente.';
    } elseif ($usuario === '' || $senha === '') {
        $erro = 'Preencha usuário e senha.';
    } else {
        $erro = fazer_login($usuario, $senha);
        if ($erro === null) {
            flash('ok', 'Bem-vindo(a), ' . admin_logado()['nome'] . '!');
            redirecionar('index.php');
        }
    }
}

$mensagens = pegar_flash();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login | Admin NewsToday</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="shortcut icon" href="../img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="admin paginaLogin">

    <section class="sobHeader">
        <h5><a href="../index.php"><i class="bi bi-chevron-left"></i> Voltar para o site</a></h5>
        <div class="redesHeader">
            <i class="bi bi-facebook"></i>
            <i class="bi bi-twitter-x"></i>
            <i class="bi bi-instagram"></i>
            <i class="bi bi-linkedin"></i>
        </div>
    </section>

    <main class="loginMain">
        <form class="loginCard" method="post" action="login.php">
            <?= csrf_campo() ?>
            <img class="loginLogo" src="../img/logo.png" alt="NewsToday">
            <h1>Área do administrador</h1>
            <p class="loginSub">Entre para publicar, editar e remover notícias.</p>

            <?php foreach ($mensagens as $m): ?>
                <div class="alerta <?= e($m['tipo']) ?>"><?= e($m['mensagem']) ?></div>
            <?php endforeach; ?>
            <?php if ($erro): ?>
                <div class="alerta erro"><i class="bi bi-exclamation-triangle-fill"></i> <?= e($erro) ?></div>
            <?php endif; ?>

            <label class="campo">
                <span>Usuário</span>
                <div class="campoIcone">
                    <i class="bi bi-person"></i>
                    <input type="text" name="usuario" value="<?= e($usuario) ?>" autocomplete="username" required autofocus>
                </div>
            </label>

            <label class="campo">
                <span>Senha</span>
                <div class="campoIcone">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="senha" autocomplete="current-password" required>
                </div>
            </label>

            <button class="botaoAzul botaoGrande" type="submit">Entrar <i class="bi bi-arrow-right"></i></button>
        </form>
    </main>

    <footer class="rodape">
        <h6> © <?= date('Y') ?> NewsToday. Todos os direitos reservados. </h6>
        <div class="sobreFooter"></div>
        <div class="redesFooter"></div>
    </footer>
    <script src="../js/script.js"></script>
</body>

</html>

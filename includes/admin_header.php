<?php
/*
 * Cabeçalho do painel administrativo (mesma identidade visual do site).
 * Variáveis: $tituloPagina, $abaAtiva ('noticias' | 'nova' | 'inscritos' | 'senha')
 */
$admin = admin_logado();
$abaAtiva = isset($abaAtiva) ? $abaAtiva : '';
$mensagens = pegar_flash();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title><?= e(isset($tituloPagina) ? $tituloPagina : 'Painel') ?> | Admin NewsToday</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
    <link rel="shortcut icon" href="<?= asset('img/favicon.png') ?>" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="admin">

    <section class="sobHeader">
        <h5><i class="bi bi-shield-lock"></i> Painel administrativo</h5>
        <div class="redesHeader adminOla">
            <span><i class="bi bi-person-circle"></i> Olá, <?= e($admin['nome']) ?></span>
        </div>
    </section>

    <header class="adminHeader">
        <a href="index.php" class="adminMarca">
            <img class="adminLogo" src="<?= asset('img/logo.png') ?>" alt="NewsToday">
        </a>
        <nav class="adminMenu">
            <a href="index.php" class="<?= $abaAtiva === 'noticias' ? 'ativo' : '' ?>"><i class="bi bi-newspaper"></i> Notícias</a>
            <a href="noticia.php" class="<?= $abaAtiva === 'nova' ? 'ativo' : '' ?>"><i class="bi bi-plus-circle"></i> Nova notícia</a>
            <a href="inscritos.php" class="<?= $abaAtiva === 'inscritos' ? 'ativo' : '' ?>"><i class="bi bi-envelope"></i> Inscritos</a>
            <a href="senha.php" class="<?= $abaAtiva === 'senha' ? 'ativo' : '' ?>"><i class="bi bi-key"></i> Alterar senha</a>
        </nav>
        <div class="adminAcoes">
            <a class="botaoClaro" href="<?= asset('index.php') ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Ver site</a>
            <form action="logout.php" method="post">
                <?= csrf_campo() ?>
                <button class="botaoAzul" type="submit"><i class="bi bi-box-arrow-right"></i> Sair</button>
            </form>
        </div>
    </header>

    <main class="adminMain">
        <?php foreach ($mensagens as $m): ?>
            <div class="alerta <?= e($m['tipo']) ?>">
                <i class="bi <?= $m['tipo'] === 'ok' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
                <?= e($m['mensagem']) ?>
            </div>
        <?php endforeach; ?>

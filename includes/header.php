<?php
/*
 * Cabeçalho público (mesmo visual do site original).
 * Variáveis opcionais antes de incluir:
 *   $tituloPagina → texto do <title>
 *   $menuAtivo    → slug da categoria ativa no menu
 *   $buscaAtual   → texto já digitado na busca
 */
$tituloPagina = isset($tituloPagina) ? $tituloPagina . ' | NewsToday' : 'NewsToday';
$menuAtivo    = isset($menuAtivo) ? $menuAtivo : 'inicio';
$buscaAtual   = isset($buscaAtual) ? $buscaAtual : '';
$ultimas      = buscar_noticias([], 1);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title><?= e($tituloPagina) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($descricaoPagina)): ?>
        <meta name="description" content="<?= e($descricaoPagina) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="shortcut icon" href="<?= asset('img/favicon.png') ?>" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

    <div class="page-transition"></div>

    <section class="sobHeader">
        <?php if ($ultimas): ?>
            <a class="sobHeaderLink" href="<?= noticia_url($ultimas[0]) ?>">
                <h5>Últimas notícias: <?= e(resumir($ultimas[0]['titulo'], 60)) ?> <i class="bi bi-chevron-right"></i></h5>
            </a>
        <?php else: ?>
            <h5>Últimas notícias: em breve novidades por aqui <i class="bi bi-chevron-right"></i></h5>
        <?php endif; ?>

        <div class="redesHeader">
            <i class="bi bi-facebook"></i>
            <i class="bi bi-twitter-x"></i>
            <i class="bi bi-instagram"></i>
            <i class="bi bi-linkedin"></i>
        </div>
    </section>

    <header class="header">
        <img class="logo" src="<?= asset('img/logo.png') ?>" alt="Logo principal da empresa" onclick="location.href='<?= asset('index.php') ?>'" style="cursor: pointer">
        <form class="barraPesquisa" action="<?= asset('noticias.php') ?>" method="get" role="search">
            <input type="search" name="q" value="<?= e($buscaAtual) ?>" placeholder="Buscar notícias, assuntos..." aria-label="Buscar notícias">
            <button type="submit" aria-label="Buscar"><i class="bi bi-search lupa"></i></button>
        </form>
        <nav class="menu">
            <a href="<?= asset('index.php') ?>" class="<?= $menuAtivo === 'inicio' ? 'ativo' : '' ?>">Início</a>
            <a href="<?= lista_url(['categoria' => 'tecnologia']) ?>" class="<?= $menuAtivo === 'tecnologia' ? 'ativo' : '' ?>">Tecnologia</a>
            <a href="<?= lista_url(['categoria' => 'esportes']) ?>" class="<?= $menuAtivo === 'esportes' ? 'ativo' : '' ?>">Esportes</a>
            <a href="<?= lista_url(['categoria' => 'economia']) ?>" class="<?= $menuAtivo === 'economia' ? 'ativo' : '' ?>">Economia</a>
        </nav>
        <a class="butPesquisa" href="<?= asset('noticias.php') ?>" aria-label="Buscar notícias">
            <i class="bi bi-search lupaMob"></i>
        </a>
        <button class="containerContato" type="button" onclick="document.getElementById('contato').scrollIntoView({ behavior: 'smooth' })">
            <h3>Contato <i class="contato bi bi-telephone-fill"></i></h3>
        </button>
    </header>

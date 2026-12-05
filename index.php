<?php
/*
 * Página inicial — as notícias agora vêm do banco de dados.
 */
require __DIR__ . '/includes/bootstrap.php';

// Filtro dos botões da seção "Destaques"
$categoria = isset($_GET['categoria']) && categoria_valida($_GET['categoria']) ? $_GET['categoria'] : '';

// Notícia principal (hero) + 3 notícias laterais
$principal = destaque_principal();
$idsUsados = $principal ? [$principal['id']] : [];
$laterais  = buscar_noticias(['excluir' => $idsUsados], 3);
$idsUsados = array_merge($idsUsados, array_column($laterais, 'id'));

// Cards da seção "Destaques" (sem repetir as notícias do topo quando não há filtro)
$filtroCards = $categoria ? ['categoria' => $categoria] : ['excluir' => $idsUsados];
$cards = buscar_noticias($filtroCards, 8);

// Mais lidas
$maisLidas = buscar_noticias(['ordem' => 'lidas'], 4);

// Mensagem da newsletter (vinda de inscrever.php)
$mensagens = pegar_flash();

$tituloPagina = null;
$descricaoPagina = 'NewsToday — as principais notícias do Brasil e do mundo.';
require __DIR__ . '/includes/header.php';
?>

    <main>
        <section class="hero">
            <?php if ($principal): ?>
                <div class="containerHero">
                    <div class="heroFundo" style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7)), url('<?= e(imagem_url($principal['imagem'])) ?>');"></div>
                    <a href="<?= noticia_url($principal) ?>">
                        <div class="conteudoHero">
                            <h5>Destaque</h5>
                            <h1><?= e($principal['titulo']) ?></h1>
                            <p><?= e(resumir($principal['subtitulo'], 330)) ?></p>

                            <div class="conteudoInfo">
                                <i class="relogio bi bi-clock"></i>
                                <span><?= e(tempo_relativo($principal['publicado_em'])) ?> | <?= e(nome_categoria($principal['categoria'])) ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php else: ?>
                <div class="containerHero heroVazio">
                    <div class="conteudoHero">
                        <h5>NewsToday</h5>
                        <h1>Nenhuma notícia publicada ainda</h1>
                        <p>Entre na área do admin para cadastrar a primeira notícia do portal.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($laterais as $i => $n): ?>
                <a class="containerAside aside<?= $i + 1 ?>" href="<?= noticia_url($n) ?>">
                    <div class="imagemAside">
                        <img src="<?= e(imagem_url($n['imagem'])) ?>" alt="<?= e($n['titulo']) ?>">
                    </div>
                    <div class="infoAside">
                        <h3><?= e(nome_categoria($n['categoria'])) ?></h3>
                        <h2><?= e($n['titulo']) ?></h2>
                        <div class="asideInfo info<?= $i + 1 ?>">
                            <i class="relogio bi bi-clock"></i> <span><?= e(tempo_relativo($n['publicado_em'])) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </section>

        <section class="destaques" id="destaques">
            <div class="containerDestaques">
                <h2>Destaques</h2>
                <form class="botoes" action="index.php#destaques" method="get">
                    <button class="butDestaques <?= $categoria === '' ? 'ativo' : '' ?>" name="categoria" value="">Todas</button>
                    <?php foreach (['politica', 'tecnologia', 'esportes', 'saude', 'mundo', 'educacao', 'economia'] as $slug): ?>
                        <button class="butDestaques <?= $categoria === $slug ? 'ativo' : '' ?>" name="categoria" value="<?= $slug ?>"><?= e(nome_categoria($slug)) ?></button>
                    <?php endforeach; ?>
                </form>
            </div>

            <div class="containerCards">
                <?php foreach ($cards as $n): ?>
                    <?php include __DIR__ . '/includes/card.php'; ?>
                <?php endforeach; ?>

                <?php if (!$cards): ?>
                    <div class="listaVazia">
                        <i class="bi bi-newspaper"></i>
                        <p>Nenhuma notícia em <strong><?= e(nome_categoria($categoria)) ?></strong> por enquanto.</p>
                    </div>
                <?php endif; ?>
            </div>

            <form class="containerBanner" id="newsletter" action="inscrever.php" method="post">
                <?= csrf_campo() ?>
                <i class="bi bi-envelope-fill"></i>
                <div class="bannerTexto">
                    <h3>Receba as principais notícias no seu e-mail</h3>
                    <?php if ($mensagens): ?>
                        <?php foreach ($mensagens as $m): ?>
                            <p class="bannerAviso <?= e($m['tipo']) ?>"><?= e($m['mensagem']) ?></p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Fique por dentro de tudo o que acontece no Brasil e no mundo.</p>
                    <?php endif; ?>
                </div>
                <input class="bannerInput" type="email" name="email" placeholder="Seu melhor e-mail" required>
                <button class="bannerBtn" type="submit">Inscrever-se</button>
            </form>

            <div class="containerLidos">
                <h2>Mais lidas</h2>
                <?php foreach ($maisLidas as $i => $n): ?>
                    <div class="lidoItem">
                        <span class="lidoNum"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <a class="lidoInfo" href="<?= noticia_url($n) ?>">
                            <h3><?= e($n['titulo']) ?></h3>
                            <span><?= e(tempo_relativo($n['publicado_em'])) ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>

                <a class="verMais" href="<?= lista_url(['ordem' => 'lidas']) ?>">Ver mais lidas <i class="bi bi-chevron-right"></i></a>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

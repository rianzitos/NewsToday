<?php
/*
 * Página de uma notícia: noticia.php?slug=titulo-da-noticia
 * (substitui a antiga paginas/corinthians.html — agora serve para qualquer notícia)
 */
require __DIR__ . '/includes/bootstrap.php';

$slug = isset($_GET['slug']) ? (string) $_GET['slug'] : '';
$noticia = $slug !== '' ? noticia_por_slug($slug) : null;

if (!$noticia) {
    http_response_code(404);
    $tituloPagina = 'Notícia não encontrada';
    require __DIR__ . '/includes/header.php';
    ?>
    <main class="bodyCor">
        <div class="naoEncontrada">
            <i class="bi bi-emoji-frown"></i>
            <h1>Notícia não encontrada</h1>
            <p>A notícia que você procura pode ter sido removida ou o endereço está incorreto.</p>
            <a class="botaoAzul" href="index.php">Voltar para o início</a>
        </div>
    </main>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

if (registrar_visualizacao($noticia['id'])) {
    $noticia['visualizacoes']++;
}

$relacionadas    = leia_tambem($noticia, 4);
$tituloPagina    = $noticia['titulo'];
$descricaoPagina = resumir($noticia['subtitulo'], 160);
$menuAtivo       = $noticia['categoria'];
require __DIR__ . '/includes/header.php';
?>

    <main class="bodyCor">
        <div class="noticiaLayout">

            <article class="tituloNoticia">
                <h6>
                    <a href="index.php"><span>Início</span></a> &gt;
                    <a href="<?= lista_url(['categoria' => $noticia['categoria']]) ?>"><span><?= e(nome_categoria($noticia['categoria'])) ?></span></a> &gt;
                    <?= e(resumir($noticia['titulo'], 70)) ?>
                </h6>
                <h5><?= e(nome_categoria($noticia['categoria'])) ?></h5>
                <div class="titulo">
                    <h1><?= e($noticia['titulo']) ?></h1>
                    <h4><?= e($noticia['subtitulo']) ?></h4>
                    <p>
                        Por <span><?= e($noticia['autor']) ?> </span>| <i class="bi bi-calendar"></i> <?= e(data_extenso($noticia['publicado_em'])) ?>
                        <?php if (!empty($noticia['atualizado_em'])): ?>
                            <small class="atualizado">· Atualizado em <?= e(data_extenso($noticia['atualizado_em'])) ?></small>
                        <?php endif; ?>
                    </p>
                </div>
                <?php if (!empty($noticia['imagem'])): ?>
                    <div class="imagemNoticia">
                        <img src="<?= e(imagem_url($noticia['imagem'])) ?>" alt="<?= e($noticia['titulo']) ?>">
                    </div>
                <?php endif; ?>
                <div class="descNoticia">
                    <?= formatar_conteudo($noticia['conteudo']) ?>
                </div>
                <p class="visualizacoes"><i class="bi bi-eye"></i> <?= (int) $noticia['visualizacoes'] ?> visualizações</p>
            </article>

            <!-- ASIDE LATERAL -->
            <aside class="noticiaAside">

                <div class="asideCompartilhar">
                    <h3>Compartilhe esta notícia</h3>
                    <div class="shareIcons">
                        <button class="shareBtn shareFb" title="Facebook"
                            onclick="window.open('https://facebook.com/sharer/sharer.php?u='+encodeURIComponent(location.href))">
                            <i class="bi bi-facebook"></i>
                        </button>
                        <button class="shareBtn shareTw" title="X / Twitter"
                            onclick="window.open('https://twitter.com/intent/tweet?url='+encodeURIComponent(location.href))">
                            <i class="bi bi-twitter-x"></i>
                        </button>
                        <button class="shareBtn shareWa" title="WhatsApp"
                            onclick="window.open('https://wa.me/?text='+encodeURIComponent(location.href))">
                            <i class="bi bi-whatsapp"></i>
                        </button>
                        <button class="shareBtn shareLink" title="Copiar link"
                            onclick="navigator.clipboard.writeText(location.href).then(()=>alert('Link copiado!'))">
                            <i class="bi bi-link-45deg"></i>
                        </button>
                    </div>
                </div>

                <?php if ($relacionadas): ?>
                    <div class="asideLeiaTambem">
                        <h3>Leia também</h3>

                        <?php foreach ($relacionadas as $r): ?>
                            <a href="<?= noticia_url($r) ?>" class="leiaCard">
                                <img src="<?= e(imagem_url($r['imagem'])) ?>" alt="<?= e($r['titulo']) ?>">
                                <div class="leiaInfo">
                                    <span class="leiaCat"><?= e(nome_categoria($r['categoria'])) ?></span>
                                    <p class="leiaTitulo"><?= e($r['titulo']) ?></p>
                                    <span class="leiaTempo"><?= e(tempo_relativo($r['publicado_em'])) ?></span>
                                </div>
                            </a>
                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>
            </aside>

        </div>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

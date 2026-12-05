<?php /* Card de notícia (usado na home e na listagem). Espera a variável $n. */ ?>
<a class="cardDestaque" href="<?= noticia_url($n) ?>">
    <img src="<?= e(imagem_url($n['imagem'])) ?>" alt="<?= e($n['titulo']) ?>" loading="lazy">
    <div class="cardBody">
        <p class="cardCategoria"><?= e(nome_categoria($n['categoria'])) ?></p>
        <h3 class="cardTitulo"><?= e($n['titulo']) ?></h3>
        <p class="cardInfo"><i class="bi bi-clock"></i> <?= e(tempo_relativo($n['publicado_em'])) ?></p>
    </div>
</a>

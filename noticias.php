<?php
/*
 * Listagem de notícias: busca, categorias, "mais lidas" e paginação.
 *   noticias.php?categoria=esportes
 *   noticias.php?q=corinthians
 *   noticias.php?ordem=lidas
 */
require __DIR__ . '/includes/bootstrap.php';

$categoria = isset($_GET['categoria']) && categoria_valida($_GET['categoria']) ? $_GET['categoria'] : '';
$busca     = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$ordem     = (isset($_GET['ordem']) && $_GET['ordem'] === 'lidas') ? 'lidas' : 'recentes';
$pagina    = max(1, isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1);

$filtros = ['categoria' => $categoria, 'q' => $busca, 'ordem' => $ordem];
$total   = contar_noticias($filtros);
$paginas = max(1, (int) ceil($total / NOTICIAS_POR_PAGINA));
$pagina  = min($pagina, $paginas);
$lista   = buscar_noticias($filtros, NOTICIAS_POR_PAGINA, ($pagina - 1) * NOTICIAS_POR_PAGINA);

if ($busca !== '') {
    $titulo = 'Resultados para "' . $busca . '"';
} elseif ($ordem === 'lidas') {
    $titulo = 'Mais lidas';
} elseif ($categoria) {
    $titulo = nome_categoria($categoria);
} else {
    $titulo = 'Todas as notícias';
}

$tituloPagina = $titulo;
$menuAtivo    = $categoria ?: 'lista';
$buscaAtual   = $busca;
require __DIR__ . '/includes/header.php';
?>

    <main class="listaPagina">
        <section class="listaTopo">
            <h6><a href="index.php"><span>Início</span></a> &gt; <?= e($titulo) ?></h6>
            <h1><?= e($titulo) ?></h1>
            <p class="listaTotal">
                <?= $total === 1 ? '1 notícia encontrada' : $total . ' notícias encontradas' ?>
                <?php if ($busca !== '' && $categoria): ?> em <?= e(nome_categoria($categoria)) ?><?php endif; ?>
            </p>

            <form class="buscaGrande" action="noticias.php" method="get" role="search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Buscar notícias, assuntos..." aria-label="Buscar notícias">
                <?php if ($categoria): ?><input type="hidden" name="categoria" value="<?= e($categoria) ?>"><?php endif; ?>
                <?php if ($ordem === 'lidas'): ?><input type="hidden" name="ordem" value="lidas"><?php endif; ?>
                <button type="submit">Buscar</button>
            </form>

            <form class="botoes" action="noticias.php" method="get">
                <?php if ($busca !== ''): ?><input type="hidden" name="q" value="<?= e($busca) ?>"><?php endif; ?>
                <?php if ($ordem === 'lidas'): ?><input type="hidden" name="ordem" value="lidas"><?php endif; ?>
                <button class="butDestaques <?= $categoria === '' ? 'ativo' : '' ?>" name="categoria" value="">Todas</button>
                <?php foreach (categorias() as $slug => $nome): ?>
                    <button class="butDestaques <?= $categoria === $slug ? 'ativo' : '' ?>" name="categoria" value="<?= $slug ?>"><?= e($nome) ?></button>
                <?php endforeach; ?>
            </form>
        </section>

        <section class="containerCards listaCards">
            <?php foreach ($lista as $n): ?>
                <?php include __DIR__ . '/includes/card.php'; ?>
            <?php endforeach; ?>

            <?php if (!$lista): ?>
                <div class="listaVazia">
                    <i class="bi bi-search"></i>
                    <p>Nenhuma notícia encontrada. Tente outro termo ou categoria.</p>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($paginas > 1): ?>
            <nav class="paginacao" aria-label="Paginação">
                <?php $params = ['categoria' => $categoria, 'q' => $busca, 'ordem' => $ordem === 'lidas' ? 'lidas' : '']; ?>
                <?php if ($pagina > 1): ?>
                    <a href="<?= lista_url($params + ['pagina' => $pagina - 1]) ?>"><i class="bi bi-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $paginas; $p++): ?>
                    <a class="<?= $p === $pagina ? 'ativo' : '' ?>" href="<?= lista_url($params + ['pagina' => $p]) ?>"><?= $p ?></a>
                <?php endfor; ?>
                <?php if ($pagina < $paginas): ?>
                    <a href="<?= lista_url($params + ['pagina' => $pagina + 1]) ?>"><i class="bi bi-chevron-right"></i></a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

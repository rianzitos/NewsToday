<?php
/*
 * Painel: lista de notícias cadastradas, com busca, filtro e ações.
 */
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
exigir_login();

$categoria = isset($_GET['categoria']) && categoria_valida($_GET['categoria']) ? $_GET['categoria'] : '';
$busca     = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$pagina    = max(1, isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1);
$porPagina = 10;

$filtros = ['categoria' => $categoria, 'q' => $busca];
$total   = contar_noticias($filtros);
$paginas = max(1, (int) ceil($total / $porPagina));
$pagina  = min($pagina, $paginas);
$lista   = buscar_noticias($filtros, $porPagina, ($pagina - 1) * $porPagina);

// Números do topo
$totalNoticias = contar_noticias();
$totalViews    = (int) db()->query('SELECT COALESCE(SUM(visualizacoes), 0) FROM noticias')->fetchColumn();
$totalInscritos = (int) db()->query('SELECT COUNT(*) FROM inscritos')->fetchColumn();
$principal     = destaque_principal();

$tituloPagina = 'Notícias';
$abaAtiva = 'noticias';
require __DIR__ . '/../includes/admin_header.php';
?>

        <div class="adminTopo">
            <div>
                <h1>Notícias</h1>
                <p>Gerencie tudo o que aparece no portal.</p>
            </div>
            <a class="botaoAzul" href="noticia.php"><i class="bi bi-plus-lg"></i> Nova notícia</a>
        </div>

        <section class="estatisticas">
            <div class="estatistica">
                <i class="bi bi-newspaper"></i>
                <div><strong><?= $totalNoticias ?></strong><span>notícias publicadas</span></div>
            </div>
            <div class="estatistica">
                <i class="bi bi-eye"></i>
                <div><strong><?= number_format($totalViews, 0, ',', '.') ?></strong><span>visualizações</span></div>
            </div>
            <div class="estatistica">
                <i class="bi bi-envelope-paper"></i>
                <div><strong><?= $totalInscritos ?></strong><span>inscritos na newsletter</span></div>
            </div>
            <div class="estatistica">
                <i class="bi bi-star-fill"></i>
                <div>
                    <strong class="pequeno"><?= $principal ? e(resumir($principal['titulo'], 60)) : '—' ?></strong>
                    <span>destaque da página inicial</span>
                </div>
            </div>
        </section>

        <section class="cartao">
            <form class="filtros" method="get" action="index.php">
                <div class="campoIcone">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Buscar pelo título ou texto...">
                </div>
                <select name="categoria" aria-label="Categoria">
                    <option value="">Todas as categorias</option>
                    <?php foreach (categorias() as $slug => $nome): ?>
                        <option value="<?= $slug ?>" <?= $categoria === $slug ? 'selected' : '' ?>><?= e($nome) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="botaoAzul" type="submit">Filtrar</button>
                <?php if ($busca !== '' || $categoria): ?>
                    <a class="botaoClaro" href="index.php">Limpar</a>
                <?php endif; ?>
            </form>

            <?php if (!$lista): ?>
                <div class="listaVazia">
                    <i class="bi bi-inbox"></i>
                    <p>Nenhuma notícia encontrada.</p>
                    <a class="botaoAzul" href="noticia.php"><i class="bi bi-plus-lg"></i> Cadastrar notícia</a>
                </div>
            <?php else: ?>
                <div class="tabelaWrap">
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th>Notícia</th>
                                <th>Categoria</th>
                                <th>Publicada</th>
                                <th class="num">Views</th>
                                <th class="acoesCol">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista as $n): ?>
                                <tr>
                                    <td>
                                        <div class="tabelaNoticia">
                                            <img src="<?= e(imagem_url($n['imagem'])) ?>" alt="">
                                            <div>
                                                <strong><?= e($n['titulo']) ?></strong>
                                                <small>
                                                    Por <?= e($n['autor']) ?>
                                                    <?php if ($n['destaque']): ?><span class="selo"><i class="bi bi-star-fill"></i> Destaque</span><?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="etiqueta"><?= e(nome_categoria($n['categoria'])) ?></span></td>
                                    <td class="data"><?= date('d/m/Y H:i', strtotime($n['publicado_em'])) ?></td>
                                    <td class="num"><?= (int) $n['visualizacoes'] ?></td>
                                    <td class="acoesCol">
                                        <div class="acoes">
                                            <a class="iconeBotao" href="<?= noticia_url($n) ?>" target="_blank" title="Ver no site"><i class="bi bi-eye"></i></a>
                                            <a class="iconeBotao" href="noticia.php?id=<?= (int) $n['id'] ?>" title="Editar"><i class="bi bi-pencil"></i></a>
                                            <form action="excluir.php" method="post" data-confirmar="Tem certeza que deseja excluir a notícia &quot;<?= e(resumir($n['titulo'], 60)) ?>&quot;? Essa ação não pode ser desfeita.">
                                                <?= csrf_campo() ?>
                                                <input type="hidden" name="id" value="<?= (int) $n['id'] ?>">
                                                <button class="iconeBotao perigo" type="submit" title="Excluir"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($paginas > 1): ?>
                    <nav class="paginacao">
                        <?php for ($p = 1; $p <= $paginas; $p++): ?>
                            <a class="<?= $p === $pagina ? 'ativo' : '' ?>" href="?<?= e(http_build_query(['q' => $busca, 'categoria' => $categoria, 'pagina' => $p])) ?>"><?= $p ?></a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

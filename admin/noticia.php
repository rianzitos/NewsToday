<?php
/*
 * Cadastro e edição de notícias.
 *   noticia.php        → nova notícia
 *   noticia.php?id=5   → editar a notícia 5
 */
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
exigir_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$editando = $id > 0;
$original = null;

if ($editando) {
    $original = noticia_por_id($id);
    if (!$original) {
        flash('erro', 'Notícia não encontrada.');
        redirecionar('index.php');
    }
}

// Valores do formulário (vazios, da notícia sendo editada ou do POST com erro)
$dados = [
    'titulo'    => $original ? $original['titulo'] : '',
    'subtitulo' => $original ? $original['subtitulo'] : '',
    'conteudo'  => $original ? $original['conteudo'] : '',
    'categoria' => $original ? $original['categoria'] : '',
    'autor'     => $original ? $original['autor'] : admin_logado()['nome'],
    'destaque'  => $original ? (int) $original['destaque'] : 0,
];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['titulo', 'subtitulo', 'conteudo', 'categoria', 'autor'] as $campo) {
        $dados[$campo] = isset($_POST[$campo]) ? trim((string) $_POST[$campo]) : '';
    }
    $dados['destaque'] = !empty($_POST['destaque']) ? 1 : 0;
    $removerImagem = !empty($_POST['remover_imagem']);

    // Validação
    if (!csrf_valido()) {
        $erros['geral'] = 'Sessão expirada. Envie o formulário novamente.';
    }
    if (mb_strlen($dados['titulo'], 'UTF-8') < 5) {
        $erros['titulo'] = 'O título precisa ter pelo menos 5 caracteres.';
    } elseif (mb_strlen($dados['titulo'], 'UTF-8') > 255) {
        $erros['titulo'] = 'O título pode ter no máximo 255 caracteres.';
    }
    if (mb_strlen($dados['subtitulo'], 'UTF-8') < 10) {
        $erros['subtitulo'] = 'Escreva um resumo (linha fina) com pelo menos 10 caracteres.';
    }
    if (mb_strlen($dados['conteudo'], 'UTF-8') < 20) {
        $erros['conteudo'] = 'O texto da notícia precisa ter pelo menos 20 caracteres.';
    }
    if (!categoria_valida($dados['categoria'])) {
        $erros['categoria'] = 'Escolha uma categoria.';
    }
    if ($dados['autor'] === '') {
        $erros['autor'] = 'Informe o autor.';
    } elseif (mb_strlen($dados['autor'], 'UTF-8') > 100) {
        $erros['autor'] = 'O nome do autor pode ter no máximo 100 caracteres.';
    }

    // Upload (só se o resto estiver válido, para não deixar arquivos soltos)
    $novaImagem = null;
    if (!$erros) {
        list($novaImagem, $erroUpload) = salvar_upload('imagem');
        if ($erroUpload) {
            $erros['imagem'] = $erroUpload;
        }
    }

    if (!$erros) {
        $imagemFinal = $original ? $original['imagem'] : null;
        if ($novaImagem) {
            $imagemFinal = $novaImagem;
        } elseif ($removerImagem) {
            $imagemFinal = null;
        }

        $pdo = db();
        $pdo->beginTransaction();

        // Só pode existir um destaque principal: ao marcar este, desmarca os outros
        if ($dados['destaque']) {
            $pdo->prepare('UPDATE noticias SET destaque = 0 WHERE id <> ?')->execute([$id]);
        }

        if ($editando) {
            $slug = $dados['titulo'] === $original['titulo'] ? $original['slug'] : slug_unico($dados['titulo'], $id);
            $pdo->prepare('UPDATE noticias SET titulo = ?, slug = ?, subtitulo = ?, conteudo = ?, categoria = ?,
                    imagem = ?, autor = ?, destaque = ?, atualizado_em = ? WHERE id = ?')
                ->execute([$dados['titulo'], $slug, $dados['subtitulo'], $dados['conteudo'], $dados['categoria'],
                    $imagemFinal, $dados['autor'], $dados['destaque'], agora(), $id]);
        } else {
            $slug = slug_unico($dados['titulo']);
            $pdo->prepare('INSERT INTO noticias (titulo, slug, subtitulo, conteudo, categoria, imagem, autor, destaque, visualizacoes, publicado_em)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?)')
                ->execute([$dados['titulo'], $slug, $dados['subtitulo'], $dados['conteudo'], $dados['categoria'],
                    $imagemFinal, $dados['autor'], $dados['destaque'], agora()]);
        }

        $pdo->commit();

        // Apaga do disco a imagem antiga que foi trocada/removida
        if ($original && $original['imagem'] && $original['imagem'] !== $imagemFinal) {
            apagar_upload($original['imagem']);
        }

        flash('ok', $editando ? 'Notícia atualizada com sucesso!' : 'Notícia publicada com sucesso!');
        redirecionar('index.php');
    }
}

$tituloPagina = $editando ? 'Editar notícia' : 'Nova notícia';
$abaAtiva = $editando ? 'noticias' : 'nova';
require __DIR__ . '/../includes/admin_header.php';

function erro_campo($erros, $campo)
{
    return isset($erros[$campo]) ? '<small class="erroCampo"><i class="bi bi-exclamation-circle"></i> ' . e($erros[$campo]) . '</small>' : '';
}
?>

        <div class="adminTopo">
            <div>
                <h6 class="migalha"><a href="index.php"><span>Notícias</span></a> &gt; <?= $editando ? 'Editar' : 'Nova' ?></h6>
                <h1><?= $editando ? 'Editar notícia' : 'Nova notícia' ?></h1>
                <p><?= $editando ? 'Altere os campos e salve para atualizar a notícia no site.' : 'Preencha os campos abaixo para publicar no portal.' ?></p>
            </div>
            <?php if ($editando): ?>
                <a class="botaoClaro" href="<?= noticia_url($original) ?>" target="_blank"><i class="bi bi-eye"></i> Ver no site</a>
            <?php endif; ?>
        </div>

        <?php if (isset($erros['geral'])): ?>
            <div class="alerta erro"><i class="bi bi-exclamation-triangle-fill"></i> <?= e($erros['geral']) ?></div>
        <?php elseif ($erros): ?>
            <div class="alerta erro"><i class="bi bi-exclamation-triangle-fill"></i> Corrija os campos destacados abaixo.</div>
        <?php endif; ?>

        <form class="formNoticia" method="post" enctype="multipart/form-data" action="noticia.php<?= $editando ? '?id=' . $id : '' ?>" novalidate>
            <?= csrf_campo() ?>
            <input type="hidden" name="MAX_FILE_SIZE" value="<?= UPLOAD_MAX_BYTES ?>">

            <section class="cartao formPrincipal">
                <label class="campo <?= isset($erros['titulo']) ? 'comErro' : '' ?>">
                    <span>Título *</span>
                    <input type="text" name="titulo" value="<?= e($dados['titulo']) ?>" maxlength="255" placeholder="Ex.: Corinthians vence e conquista o título" required>
                    <?= erro_campo($erros, 'titulo') ?>
                </label>

                <label class="campo <?= isset($erros['subtitulo']) ? 'comErro' : '' ?>">
                    <span>Resumo / linha fina *</span>
                    <textarea name="subtitulo" rows="3" placeholder="Um parágrafo curto que resume a notícia (aparece no destaque e abaixo do título)." required><?= e($dados['subtitulo']) ?></textarea>
                    <?= erro_campo($erros, 'subtitulo') ?>
                </label>

                <label class="campo <?= isset($erros['conteudo']) ? 'comErro' : '' ?>">
                    <span>Texto da notícia *</span>
                    <textarea name="conteudo" rows="14" placeholder="Escreva a notícia. Deixe uma linha em branco para separar os parágrafos." required><?= e($dados['conteudo']) ?></textarea>
                    <small class="dica">Dica: deixe uma linha em branco entre os parágrafos.</small>
                    <?= erro_campo($erros, 'conteudo') ?>
                </label>
            </section>

            <aside class="formLateral">
                <section class="cartao">
                    <h3>Publicação</h3>

                    <label class="campo <?= isset($erros['categoria']) ? 'comErro' : '' ?>">
                        <span>Categoria *</span>
                        <select name="categoria" required>
                            <option value="">Selecione...</option>
                            <?php foreach (categorias() as $slug => $nome): ?>
                                <option value="<?= $slug ?>" <?= $dados['categoria'] === $slug ? 'selected' : '' ?>><?= e($nome) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= erro_campo($erros, 'categoria') ?>
                    </label>

                    <label class="campo <?= isset($erros['autor']) ? 'comErro' : '' ?>">
                        <span>Autor *</span>
                        <input type="text" name="autor" value="<?= e($dados['autor']) ?>" maxlength="100" required>
                        <?= erro_campo($erros, 'autor') ?>
                    </label>

                    <label class="checkbox">
                        <input type="checkbox" name="destaque" value="1" <?= $dados['destaque'] ? 'checked' : '' ?>>
                        <span><strong>Destaque principal</strong><br><small>Aparece no banner grande da página inicial.</small></span>
                    </label>
                </section>

                <section class="cartao">
                    <h3>Imagem</h3>
                    <?php $imagemAtual = $original ? $original['imagem'] : null; ?>
                    <div class="previewImagem <?= $imagemAtual ? 'temImagem' : '' ?>" id="preview">
                        <img src="<?= $imagemAtual ? e(imagem_url($imagemAtual)) : '' ?>" alt="Pré-visualização da imagem">
                        <div class="previewVazio"><i class="bi bi-image"></i><span>Nenhuma imagem selecionada</span></div>
                    </div>

                    <label class="campo <?= isset($erros['imagem']) ? 'comErro' : '' ?>">
                        <span class="botaoClaro botaoArquivo"><i class="bi bi-upload"></i> <?= $imagemAtual ? 'Trocar imagem' : 'Escolher imagem' ?></span>
                        <input class="inputArquivo" type="file" name="imagem" accept="image/jpeg,image/png,image/webp,image/gif,image/avif" data-preview="preview">
                        <small class="dica">JPG, PNG, WEBP, GIF ou AVIF — até <?= UPLOAD_MAX_BYTES / 1024 / 1024 ?> MB.</small>
                        <?= erro_campo($erros, 'imagem') ?>
                    </label>

                    <?php if ($imagemAtual): ?>
                        <label class="checkbox">
                            <input type="checkbox" name="remover_imagem" value="1">
                            <span>Remover imagem atual</span>
                        </label>
                    <?php endif; ?>
                </section>

                <div class="formBotoes">
                    <a class="botaoClaro" href="index.php">Cancelar</a>
                    <button class="botaoAzul" type="submit"><i class="bi bi-check-lg"></i> <?= $editando ? 'Salvar alterações' : 'Publicar notícia' ?></button>
                </div>
            </aside>
        </form>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

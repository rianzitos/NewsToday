<?php
/*
 * Funções auxiliares usadas no site e no painel admin.
 */

/** Escapa texto para exibir com segurança no HTML (evita XSS). */
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Monta o caminho de um arquivo do site (css, img, páginas) a partir da página atual. */
function asset($caminho)
{
    return $GLOBALS['BASE'] . ltrim($caminho, '/');
}

/** Redireciona para outra página e encerra o script. */
function redirecionar($url)
{
    header('Location: ' . $url);
    exit;
}

/** Lista de categorias do portal: slug => nome exibido. */
function categorias()
{
    return [
        'politica'   => 'Política',
        'tecnologia' => 'Tecnologia',
        'esportes'   => 'Esportes',
        'economia'   => 'Economia',
        'saude'      => 'Saúde',
        'mundo'      => 'Mundo',
        'educacao'   => 'Educação',
    ];
}

function nome_categoria($slug)
{
    $lista = categorias();
    return isset($lista[$slug]) ? $lista[$slug] : ucfirst((string) $slug);
}

function categoria_valida($slug)
{
    return array_key_exists((string) $slug, categorias());
}

/** Data/hora atual no formato do banco. */
function agora()
{
    return date('Y-m-d H:i:s');
}

/** "agora mesmo", "15min atrás", "2h atrás", "3 dias atrás" ou a data. */
function tempo_relativo($dataHora)
{
    $diferenca = time() - strtotime($dataHora);

    if ($diferenca < 60) {
        return 'agora mesmo';
    }
    if ($diferenca < 3600) {
        return floor($diferenca / 60) . 'min atrás';
    }
    if ($diferenca < 86400) {
        return floor($diferenca / 3600) . 'h atrás';
    }
    $dias = (int) floor($diferenca / 86400);
    if ($dias < 7) {
        return $dias === 1 ? 'ontem' : $dias . ' dias atrás';
    }
    return date('d/m/Y', strtotime($dataHora));
}

/** "21 de Dezembro de 2025 às 20:00" */
function data_extenso($dataHora)
{
    $meses = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho',
        'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    $t = strtotime($dataHora);
    return date('j', $t) . ' de ' . $meses[(int) date('n', $t)] . ' de ' . date('Y', $t) . ' às ' . date('H:i', $t);
}

/** Gera um "slug" para a URL: "Brasil vence!" → "brasil-vence" */
function slugify($texto)
{
    $mapa = [
        'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'ó' => 'o', 'ò' => 'o', 'õ' => 'o', 'ô' => 'o', 'ö' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n',
    ];
    $texto = mb_strtolower(trim((string) $texto), 'UTF-8');
    $texto = strtr($texto, $mapa);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    $texto = trim($texto, '-');
    if ($texto === '') {
        $texto = 'noticia';
    }
    return substr($texto, 0, 180);
}

/**
 * Transforma o texto digitado no admin em parágrafos HTML.
 * Uma linha em branco separa parágrafos; uma quebra simples vira <br>.
 */
function formatar_conteudo($texto)
{
    $texto = str_replace(["\r\n", "\r"], "\n", trim((string) $texto));
    $paragrafos = preg_split("/\n\s*\n/", $texto);
    $html = '';
    foreach ($paragrafos as $p) {
        $p = trim($p);
        if ($p !== '') {
            $html .= '<p>' . nl2br(e($p), false) . "</p>\n";
        }
    }
    return $html;
}

/** Corta um texto sem quebrar palavras. */
function resumir($texto, $limite = 160)
{
    $texto = trim(preg_replace('/\s+/', ' ', (string) $texto));
    if (mb_strlen($texto, 'UTF-8') <= $limite) {
        return $texto;
    }
    $corte = mb_substr($texto, 0, $limite, 'UTF-8');
    $espaco = mb_strrpos($corte, ' ', 0, 'UTF-8');
    if ($espaco !== false) {
        $corte = mb_substr($corte, 0, $espaco, 'UTF-8');
    }
    return rtrim($corte, ' ,.;:') . '…';
}

/**
 * Retorna a URL da imagem de uma notícia.
 * - Aceita caminhos como "img/foto.webp" ou "uploads/abc.jpg".
 * - Se o arquivo não existir com a mesma caixa (maiúsculas/minúsculas),
 *   tenta encontrar ignorando a caixa (útil ao trocar Windows → Linux).
 * - Se não houver imagem, usa uma imagem padrão.
 */
function imagem_url($imagem)
{
    static $cache = [];

    $imagem = ltrim((string) $imagem, '/');
    if ($imagem === '') {
        return asset('assets/sem-imagem.svg');
    }
    if (isset($cache[$imagem])) {
        return asset($cache[$imagem]);
    }

    $resolvida = 'assets/sem-imagem.svg';
    if (is_file(ROOT . '/' . $imagem)) {
        $resolvida = $imagem;
    } else {
        $pasta = dirname($imagem);
        $arquivo = strtolower(basename($imagem));
        if (is_dir(ROOT . '/' . $pasta)) {
            foreach (scandir(ROOT . '/' . $pasta) as $item) {
                if (strtolower($item) === $arquivo) {
                    $resolvida = $pasta . '/' . $item;
                    break;
                }
            }
        }
    }

    $cache[$imagem] = $resolvida;
    return asset($resolvida);
}

/** Link para a página de uma notícia. */
function noticia_url($noticia)
{
    return asset('noticia.php?slug=' . urlencode($noticia['slug']));
}

/** Link para a listagem de notícias com filtros. */
function lista_url(array $parametros = [])
{
    $parametros = array_filter($parametros, function ($v) {
        return $v !== null && $v !== '' && $v !== 1;
    });
    return asset('noticias.php' . ($parametros ? '?' . http_build_query($parametros) : ''));
}

/* ---------- Mensagens rápidas (flash) entre redirecionamentos ---------- */

function flash($tipo, $mensagem)
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function pegar_flash()
{
    $mensagens = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);
    return $mensagens;
}

/* ---------- Proteção CSRF para formulários ---------- */

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valido()
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

/* ---------- Upload de imagens ---------- */

/**
 * Valida e salva a imagem enviada no campo $campo.
 * Retorna [caminho, erro]. Se nenhum arquivo foi enviado, retorna [null, null].
 */
function salvar_upload($campo)
{
    if (empty($_FILES[$campo]) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }

    $arquivo = $_FILES[$campo];

    if ($arquivo['error'] === UPLOAD_ERR_INI_SIZE || $arquivo['error'] === UPLOAD_ERR_FORM_SIZE) {
        return [null, 'A imagem é muito grande. O limite é de ' . (UPLOAD_MAX_BYTES / 1024 / 1024) . ' MB.'];
    }
    if ($arquivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($arquivo['tmp_name'])) {
        return [null, 'Não foi possível enviar a imagem. Tente novamente.'];
    }
    if ($arquivo['size'] > UPLOAD_MAX_BYTES) {
        return [null, 'A imagem é muito grande. O limite é de ' . (UPLOAD_MAX_BYTES / 1024 / 1024) . ' MB.'];
    }

    // Descobre o tipo real do arquivo pelo conteúdo (não confia na extensão enviada)
    $permitidos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
        'image/avif' => 'avif',
    ];
    $mime = null;
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($arquivo['tmp_name']);
    } else {
        $info = @getimagesize($arquivo['tmp_name']);
        $mime = $info ? $info['mime'] : null;
    }
    if (!isset($permitidos[$mime])) {
        return [null, 'Formato de imagem não permitido. Use JPG, PNG, WEBP, GIF ou AVIF.'];
    }

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true)) {
        return [null, 'A pasta de uploads não existe e não pôde ser criada.'];
    }

    $nome = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $permitidos[$mime];
    if (!move_uploaded_file($arquivo['tmp_name'], UPLOAD_DIR . $nome)) {
        return [null, 'Não foi possível salvar a imagem no servidor (verifique a permissão da pasta uploads).'];
    }

    return [UPLOAD_URL . $nome, null];
}

/** Apaga uma imagem enviada pelo admin (só mexe em arquivos da pasta uploads). */
function apagar_upload($caminho)
{
    $caminho = (string) $caminho;
    if (strpos($caminho, UPLOAD_URL) !== 0) {
        return;
    }
    $arquivo = UPLOAD_DIR . basename($caminho);
    if (is_file($arquivo)) {
        @unlink($arquivo);
    }
}

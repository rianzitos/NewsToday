<?php
/*
 * Consultas ao banco relacionadas às notícias.
 * Todas usam "prepared statements" (evita SQL Injection).
 */

/**
 * Monta o trecho WHERE a partir dos filtros:
 *   categoria  → slug da categoria
 *   q          → texto buscado no título, subtítulo e conteúdo
 *   excluir    → lista de IDs que não devem aparecer
 */
function filtros_sql(array $filtros, array &$params)
{
    $condicoes = [];

    if (!empty($filtros['categoria'])) {
        $condicoes[] = 'categoria = ?';
        $params[] = $filtros['categoria'];
    }

    if (isset($filtros['q']) && trim($filtros['q']) !== '') {
        $termo = '%' . trim($filtros['q']) . '%';
        $condicoes[] = '(titulo LIKE ? OR subtitulo LIKE ? OR conteudo LIKE ?)';
        array_push($params, $termo, $termo, $termo);
    }

    if (!empty($filtros['excluir'])) {
        $ids = array_map('intval', (array) $filtros['excluir']);
        $condicoes[] = 'id NOT IN (' . implode(',', $ids) . ')';
    }

    return $condicoes ? ' WHERE ' . implode(' AND ', $condicoes) : '';
}

/** Lista notícias com filtros, ordem ("recentes" ou "lidas"), limite e deslocamento. */
function buscar_noticias(array $filtros = [], $limite = 8, $deslocamento = 0)
{
    $params = [];
    $sql = 'SELECT * FROM noticias' . filtros_sql($filtros, $params);

    $ordem = isset($filtros['ordem']) ? $filtros['ordem'] : 'recentes';
    if ($ordem === 'lidas') {
        $sql .= ' ORDER BY visualizacoes DESC, publicado_em DESC';
    } else {
        $sql .= ' ORDER BY publicado_em DESC, id DESC';
    }
    $sql .= ' LIMIT ' . (int) $limite . ' OFFSET ' . (int) $deslocamento;

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function contar_noticias(array $filtros = [])
{
    $params = [];
    $stmt = db()->prepare('SELECT COUNT(*) FROM noticias' . filtros_sql($filtros, $params));
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

/** Notícia principal da home: a mais recente marcada como destaque (ou a mais recente). */
function destaque_principal()
{
    $noticia = db()->query('SELECT * FROM noticias WHERE destaque = 1 ORDER BY publicado_em DESC LIMIT 1')->fetch();
    if (!$noticia) {
        $noticia = db()->query('SELECT * FROM noticias ORDER BY publicado_em DESC LIMIT 1')->fetch();
    }
    return $noticia ?: null;
}

function noticia_por_slug($slug)
{
    $stmt = db()->prepare('SELECT * FROM noticias WHERE slug = ?');
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function noticia_por_id($id)
{
    $stmt = db()->prepare('SELECT * FROM noticias WHERE id = ?');
    $stmt->execute([(int) $id]);
    return $stmt->fetch() ?: null;
}

/** Soma 1 visualização (uma vez por visitante/sessão, para o F5 não inflar o número). */
function registrar_visualizacao($id)
{
    if (!empty($_SESSION['vistas'][$id])) {
        return false;
    }
    $_SESSION['vistas'][$id] = true;
    db()->prepare('UPDATE noticias SET visualizacoes = visualizacoes + 1 WHERE id = ?')->execute([(int) $id]);
    return true;
}

/** Notícias para o "Leia também": primeiro da mesma categoria, depois as mais recentes. */
function leia_tambem(array $noticia, $quantidade = 4)
{
    $lista = buscar_noticias(['categoria' => $noticia['categoria'], 'excluir' => [$noticia['id']]], $quantidade);
    if (count($lista) < $quantidade) {
        $ids = array_merge([$noticia['id']], array_column($lista, 'id'));
        $lista = array_merge($lista, buscar_noticias(['excluir' => $ids], $quantidade - count($lista)));
    }
    return $lista;
}

/** Gera um slug que ainda não existe no banco ("titulo", "titulo-2", "titulo-3"...). */
function slug_unico($titulo, $ignorarId = 0)
{
    $base = slugify($titulo);
    $slug = $base;
    $n = 2;
    $stmt = db()->prepare('SELECT COUNT(*) FROM noticias WHERE slug = ? AND id <> ?');
    while (true) {
        $stmt->execute([$slug, (int) $ignorarId]);
        if (!$stmt->fetchColumn()) {
            return $slug;
        }
        $slug = $base . '-' . $n++;
    }
}

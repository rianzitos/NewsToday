<?php
/*
 * Exclui uma notícia (somente via POST, com token CSRF).
 */
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido()) {
    flash('erro', 'Requisição inválida.');
    redirecionar('index.php');
}

$noticia = noticia_por_id(isset($_POST['id']) ? $_POST['id'] : 0);
if (!$noticia) {
    flash('erro', 'Notícia não encontrada.');
    redirecionar('index.php');
}

db()->prepare('DELETE FROM noticias WHERE id = ?')->execute([$noticia['id']]);
apagar_upload($noticia['imagem']);

flash('ok', 'Notícia "' . resumir($noticia['titulo'], 60) . '" excluída.');
redirecionar('index.php');

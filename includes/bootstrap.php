<?php
/*
 * Arquivo carregado no início de TODAS as páginas.
 * Carrega configurações, banco de dados, funções e sessão.
 *
 * Páginas dentro de /admin definem IN_ADMIN antes de incluir este
 * arquivo, para que os caminhos (css, img, uploads...) usem "../".
 */

define('ROOT', dirname(__DIR__));

require_once __DIR__ . '/config.php';

date_default_timezone_set(FUSO_HORARIO);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/noticias.php';
require_once __DIR__ . '/auth.php';

$GLOBALS['BASE'] = defined('IN_ADMIN') ? '../' : '';

iniciar_sessao();

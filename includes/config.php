<?php
/*
 * ==========================================================
 *  NewsToday — Configurações gerais
 * ==========================================================
 *  Ajuste aqui os dados de acesso ao banco de dados.
 *
 *  - DB_DRIVER = 'mysql'  → MySQL / MariaDB (XAMPP, WAMP, Laragon...)
 *  - DB_DRIVER = 'sqlite' → arquivo local em database/newstoday.sqlite
 *                            (não precisa instalar servidor de banco)
 *
 *  Na primeira vez que o site é aberto, as tabelas são criadas
 *  automaticamente e algumas notícias de exemplo são cadastradas.
 *
 *  Também é possível sobrescrever qualquer valor com variáveis de
 *  ambiente (ex.: NT_DB_DRIVER=sqlite).
 */

function nt_env($nome, $padrao)
{
    $valor = getenv($nome);
    return ($valor === false || $valor === '') ? $padrao : $valor;
}

define('DB_DRIVER', nt_env('NT_DB_DRIVER', 'mysql'));
define('DB_HOST',   nt_env('NT_DB_HOST', '127.0.0.1'));
define('DB_PORT',   nt_env('NT_DB_PORT', '3306'));
define('DB_NAME',   nt_env('NT_DB_NAME', 'newstoday'));
define('DB_USER',   nt_env('NT_DB_USER', 'root'));
define('DB_PASS',   nt_env('NT_DB_PASS', ''));

define('SQLITE_PATH', nt_env('NT_SQLITE_PATH', dirname(__DIR__) . '/database/newstoday.sqlite'));

// Upload de imagens das notícias
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('UPLOAD_URL', 'uploads/');
define('UPLOAD_MAX_BYTES', 5 * 1024 * 1024); // 5 MB

// Paginação
define('NOTICIAS_POR_PAGINA', 8);

// Fuso horário usado para datas ("2h atrás", "21 de Dezembro de 2025 às 20:00")
define('FUSO_HORARIO', 'America/Sao_Paulo');

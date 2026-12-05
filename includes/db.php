<?php
/*
 * Conexão com o banco de dados (PDO) e instalação automática.
 *
 * Na primeira conexão o sistema verifica se as tabelas existem.
 * Se não existirem, cria tudo e cadastra:
 *   - o usuário administrador padrão  (usuário: admin | senha: admin123)
 *   - algumas notícias de exemplo (as mesmas do site estático original)
 */

function db()
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $opcoes = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        if (DB_DRIVER === 'sqlite') {
            $pasta = dirname(SQLITE_PATH);
            if (!is_dir($pasta)) {
                mkdir($pasta, 0755, true);
            }
            $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, $opcoes);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';
            try {
                $pdo = new PDO($dsn . ';dbname=' . DB_NAME, DB_USER, DB_PASS, $opcoes);
            } catch (PDOException $erro) {
                // 1049 = banco de dados não existe → cria automaticamente
                if ((int) $erro->getCode() !== 1049 && strpos($erro->getMessage(), '1049') === false) {
                    throw $erro;
                }
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
                $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', DB_NAME) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
                $pdo->exec('USE `' . str_replace('`', '', DB_NAME) . '`');
            }
        }
    } catch (PDOException $erro) {
        erro_banco($erro);
    }

    if (!tabelas_existem($pdo)) {
        instalar_banco($pdo);
    }

    return $pdo;
}

/** Mostra uma página amigável quando não é possível conectar ao banco. */
function erro_banco(PDOException $erro)
{
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>NewsToday — erro no banco</title>';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0"></head>';
    echo '<body style="font-family:sans-serif;background:#f0f2f5;padding:2rem;color:#111827">';
    echo '<div style="max-width:640px;margin:auto;background:#fff;border-radius:20px;padding:2rem">';
    echo '<h1 style="color:rgb(0,106,255)">Não foi possível conectar ao banco de dados</h1>';
    echo '<p style="margin-top:1rem">Verifique se o MySQL está ligado (no XAMPP: botão <b>Start</b> do MySQL) ';
    echo 'e se os dados em <code>includes/config.php</code> estão corretos.</p>';
    echo '<p style="margin-top:1rem;color:#6B7280">Detalhe técnico: ' . e($erro->getMessage()) . '</p>';
    echo '</div></body></html>';
    exit;
}

function tabelas_existem(PDO $pdo)
{
    if (DB_DRIVER === 'sqlite') {
        $sql = "SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'noticias'";
    } else {
        $sql = "SHOW TABLES LIKE 'noticias'";
    }
    return (bool) $pdo->query($sql)->fetchColumn();
}

function instalar_banco(PDO $pdo)
{
    if (DB_DRIVER === 'sqlite') {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS usuarios (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                nome        VARCHAR(100) NOT NULL,
                usuario     VARCHAR(50)  NOT NULL UNIQUE,
                senha_hash  VARCHAR(255) NOT NULL,
                criado_em   DATETIME     NOT NULL
            )");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS noticias (
                id             INTEGER PRIMARY KEY AUTOINCREMENT,
                titulo         VARCHAR(255) NOT NULL,
                slug           VARCHAR(200) NOT NULL UNIQUE,
                subtitulo      TEXT         NOT NULL,
                conteudo       TEXT         NOT NULL,
                categoria      VARCHAR(30)  NOT NULL,
                imagem         VARCHAR(255) NULL,
                autor          VARCHAR(100) NOT NULL,
                destaque       INTEGER      NOT NULL DEFAULT 0,
                visualizacoes  INTEGER      NOT NULL DEFAULT 0,
                publicado_em   DATETIME     NOT NULL,
                atualizado_em  DATETIME     NULL
            )");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_noticias_categoria ON noticias (categoria)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_noticias_publicado ON noticias (publicado_em)");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS inscritos (
                id         INTEGER PRIMARY KEY AUTOINCREMENT,
                email      VARCHAR(190) NOT NULL UNIQUE,
                criado_em  DATETIME     NOT NULL
            )");
    } else {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS usuarios (
                id          INT AUTO_INCREMENT PRIMARY KEY,
                nome        VARCHAR(100) NOT NULL,
                usuario     VARCHAR(50)  NOT NULL UNIQUE,
                senha_hash  VARCHAR(255) NOT NULL,
                criado_em   DATETIME     NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS noticias (
                id             INT AUTO_INCREMENT PRIMARY KEY,
                titulo         VARCHAR(255) NOT NULL,
                slug           VARCHAR(200) NOT NULL UNIQUE,
                subtitulo      TEXT         NOT NULL,
                conteudo       MEDIUMTEXT   NOT NULL,
                categoria      VARCHAR(30)  NOT NULL,
                imagem         VARCHAR(255) NULL,
                autor          VARCHAR(100) NOT NULL,
                destaque       TINYINT(1)   NOT NULL DEFAULT 0,
                visualizacoes  INT          NOT NULL DEFAULT 0,
                publicado_em   DATETIME     NOT NULL,
                atualizado_em  DATETIME     NULL,
                INDEX idx_noticias_categoria (categoria),
                INDEX idx_noticias_publicado (publicado_em)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS inscritos (
                id         INT AUTO_INCREMENT PRIMARY KEY,
                email      VARCHAR(190) NOT NULL UNIQUE,
                criado_em  DATETIME     NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    // Administrador padrão — troque a senha em "Painel > Alterar senha"!
    $existe = $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
    if (!$existe) {
        $stmt = $pdo->prepare('INSERT INTO usuarios (nome, usuario, senha_hash, criado_em) VALUES (?, ?, ?, ?)');
        $stmt->execute(['Administrador', 'admin', password_hash('admin123', PASSWORD_DEFAULT), agora()]);
    }

    $temNoticias = $pdo->query('SELECT COUNT(*) FROM noticias')->fetchColumn();
    if (!$temNoticias) {
        require __DIR__ . '/seed.php';
        $stmt = $pdo->prepare('INSERT INTO noticias
            (titulo, slug, subtitulo, conteudo, categoria, imagem, autor, destaque, visualizacoes, publicado_em)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (noticias_exemplo() as $n) {
            $stmt->execute([
                $n['titulo'],
                slugify($n['titulo']),
                $n['subtitulo'],
                $n['conteudo'],
                $n['categoria'],
                $n['imagem'],
                $n['autor'],
                $n['destaque'],
                $n['visualizacoes'],
                date('Y-m-d H:i:s', time() - $n['minutos_atras'] * 60),
            ]);
        }
    }
}

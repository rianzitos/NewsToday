<?php
/*
 * Login do administrador e controle de sessão.
 */

function iniciar_sessao()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('newstoday');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,              // JavaScript não lê o cookie
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

/** Dados do admin logado, ou null. */
function admin_logado()
{
    return isset($_SESSION['admin']) ? $_SESSION['admin'] : null;
}

/** Use no topo das páginas do painel: manda para o login quem não estiver logado. */
function exigir_login()
{
    if (!admin_logado()) {
        flash('erro', 'Faça login para acessar o painel.');
        redirecionar('login.php');
    }
}

/**
 * Tenta fazer login. Retorna null em caso de sucesso ou a mensagem de erro.
 * Após 5 tentativas erradas, bloqueia novas tentativas por 1 minuto.
 */
function fazer_login($usuario, $senha)
{
    $tentativas = isset($_SESSION['login_falhas']) ? $_SESSION['login_falhas'] : ['qtd' => 0, 'ate' => 0];
    if ($tentativas['ate'] > time()) {
        return 'Muitas tentativas. Aguarde ' . ($tentativas['ate'] - time()) . ' segundos e tente novamente.';
    }

    $stmt = db()->prepare('SELECT * FROM usuarios WHERE usuario = ?');
    $stmt->execute([trim($usuario)]);
    $conta = $stmt->fetch();

    if (!$conta || !password_verify($senha, $conta['senha_hash'])) {
        $tentativas['qtd']++;
        if ($tentativas['qtd'] >= 5) {
            $tentativas = ['qtd' => 0, 'ate' => time() + 60];
        }
        $_SESSION['login_falhas'] = $tentativas;
        return 'Usuário ou senha incorretos.';
    }

    session_regenerate_id(true); // evita sequestro de sessão
    unset($_SESSION['login_falhas']);
    $_SESSION['admin'] = [
        'id'      => (int) $conta['id'],
        'nome'    => $conta['nome'],
        'usuario' => $conta['usuario'],
    ];
    return null;
}

function fazer_logout()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

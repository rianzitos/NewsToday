<?php
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valido()) {
    fazer_logout();
    iniciar_sessao();
    flash('ok', 'Você saiu do painel.');
}
redirecionar('login.php');

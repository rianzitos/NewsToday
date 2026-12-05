<?php
/*
 * Recebe o formulário "Receba as principais notícias no seu e-mail".
 */
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';

if (!csrf_valido()) {
    flash('erro', 'Sessão expirada. Tente novamente.');
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    flash('erro', 'Digite um e-mail válido.');
} else {
    $stmt = db()->prepare('SELECT COUNT(*) FROM inscritos WHERE email = ?');
    $stmt->execute([mb_strtolower($email, 'UTF-8')]);
    if ($stmt->fetchColumn()) {
        flash('ok', 'Este e-mail já está inscrito. Obrigado!');
    } else {
        db()->prepare('INSERT INTO inscritos (email, criado_em) VALUES (?, ?)')
            ->execute([mb_strtolower($email, 'UTF-8'), agora()]);
        flash('ok', 'Inscrição feita com sucesso! Você vai receber nossas novidades.');
    }
}

redirecionar('index.php#newsletter');

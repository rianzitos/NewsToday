<?php
/*
 * Lista de e-mails inscritos na newsletter.
 */
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_valido() && !empty($_POST['id'])) {
        db()->prepare('DELETE FROM inscritos WHERE id = ?')->execute([(int) $_POST['id']]);
        flash('ok', 'Inscrito removido.');
    } else {
        flash('erro', 'Requisição inválida.');
    }
    redirecionar('inscritos.php');
}

$inscritos = db()->query('SELECT * FROM inscritos ORDER BY criado_em DESC')->fetchAll();

$tituloPagina = 'Inscritos';
$abaAtiva = 'inscritos';
require __DIR__ . '/../includes/admin_header.php';
?>

        <div class="adminTopo">
            <div>
                <h1>Inscritos na newsletter</h1>
                <p>E-mails cadastrados no banner "Receba as principais notícias no seu e-mail".</p>
            </div>
        </div>

        <section class="cartao">
            <?php if (!$inscritos): ?>
                <div class="listaVazia">
                    <i class="bi bi-envelope-open"></i>
                    <p>Ainda não há inscritos.</p>
                </div>
            <?php else: ?>
                <div class="tabelaWrap">
                    <table class="tabela">
                        <thead>
                            <tr><th>E-mail</th><th>Inscrito em</th><th class="acoesCol">Ações</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inscritos as $i): ?>
                                <tr>
                                    <td><i class="bi bi-envelope"></i> <?= e($i['email']) ?></td>
                                    <td class="data"><?= date('d/m/Y H:i', strtotime($i['criado_em'])) ?></td>
                                    <td class="acoesCol">
                                        <form method="post" data-confirmar="Remover <?= e($i['email']) ?> da lista?">
                                            <?= csrf_campo() ?>
                                            <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
                                            <button class="iconeBotao perigo" type="submit" title="Remover"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>

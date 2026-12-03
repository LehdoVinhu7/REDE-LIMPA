<h1 class="h3 mb-4">Painel administrativo</h1>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['noticias',   'bi-newspaper',        'Notícias',           'noticias/admin'],
        ['rascunhos',  'bi-pencil-square',    'Rascunhos',          'noticias/admin'],
        ['categorias', 'bi-tags',             'Categorias',         'categorias'],
        ['usuarios',   'bi-people',           'Usuários',           'usuario/admin'],
        ['avaliacoes', 'bi-hand-thumbs-up',   'Avaliações',         'avaliacao/admin'],
        ['pendentes',  'bi-hourglass-split',  'Resenhas pendentes', 'resenha/moderar?status=Pendente'],
    ];
    foreach ($cards as [$chave, $icone, $rotulo, $link]): ?>
        <div class="col-6 col-xl-2">
            <a class="text-decoration-none" href="<?= e(url($link)) ?>">
                <div class="indicador h-100">
                    <i class="bi <?= e($icone) ?>" aria-hidden="true"></i>
                    <div class="numero"><?= (int) $indicadores[$chave] ?></div>
                    <div class="small text-muted"><?= e($rotulo) ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <a class="btn btn-rl" href="<?= e(url('noticias/criar')) ?>"><i class="bi bi-plus-lg"></i> Nova notícia</a>
    <a class="btn btn-outline-rl" href="<?= e(url('categorias/criar')) ?>"><i class="bi bi-plus-lg"></i> Nova categoria</a>
</div>

<h2 class="h5">Resenhas aguardando moderação</h2>
<?php if ($pendentes): ?>
    <div class="tabela-admin">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Autor</th><th>Notícia</th><th>Resenha</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($pendentes as $r): ?>
                    <tr>
                        <td><?= e($r['autor']) ?></td>
                        <td><?= e(resumo($r['titulo'], 40)) ?></td>
                        <td><?= e(resumo($r['texto_resenha'], 80)) ?></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-rl" href="<?= e(url('resenha/moderar?status=Pendente')) ?>">Moderar</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="caixa text-muted">Nenhuma resenha pendente.</div>
<?php endif; ?>

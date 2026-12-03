<h1 class="h3 mb-3">Moderação de resenhas</h1>

<ul class="nav nav-pills mb-3">
    <?php foreach (['' => 'Todas', 'Pendente' => 'Pendentes', 'Aprovado' => 'Aprovadas', 'Rejeitado' => 'Rejeitadas'] as $valor => $rotulo): ?>
        <li class="nav-item">
            <a class="nav-link <?= $filtro === $valor ? 'active' : '' ?>"
               href="<?= e(url('resenha/moderar' . ($valor ? '?status=' . $valor : ''))) ?>"><?= e($rotulo) ?></a>
        </li>
    <?php endforeach; ?>
</ul>

<?php if ($resenhas): ?>
<div class="tabela-admin">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Autor</th><th>Notícia</th><th>Resenha</th><th>Enviada</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($resenhas as $r): ?>
                <tr>
                    <td><?= e($r['autor']) ?></td>
                    <td><a href="<?= e(url('noticias/ver/' . $r['id_noticia'])) ?>"><?= e(resumo($r['titulo'], 40)) ?></a></td>
                    <td class="texto-quebra" style="min-width:220px"><?= e($r['texto_resenha']) ?></td>
                    <td class="small text-nowrap"><?= e(data_br($r['data_envio'])) ?></td>
                    <td><span class="badge text-bg-<?= e(classe_status($r['status_moderacao'])) ?>"><?= e($r['status_moderacao']) ?></span></td>
                    <td class="text-end text-nowrap">
                        <?php if ($r['status_moderacao'] !== 'Aprovado'): ?>
                            <form class="d-inline" method="post" action="<?= e(url('resenha/aprovar/' . $r['id_resenha'])) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-check-lg"></i> Aprovar</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($r['status_moderacao'] !== 'Rejeitado'): ?>
                            <form class="d-inline" method="post" action="<?= e(url('resenha/rejeitar/' . $r['id_resenha'])) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-warning" type="submit"><i class="bi bi-x-lg"></i> Rejeitar</button>
                            </form>
                        <?php endif; ?>
                        <form class="d-inline" method="post" action="<?= e(url('resenha/excluir/' . $r['id_resenha'])) ?>" data-confirmar="Excluir esta resenha?">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Excluir"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <div class="caixa text-muted">Nenhuma resenha nesta situação.</div>
<?php endif; ?>

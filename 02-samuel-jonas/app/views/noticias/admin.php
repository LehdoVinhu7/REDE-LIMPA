<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h3 mb-0">Notícias</h1>
    <a class="btn btn-rl" href="<?= e(url('noticias/criar')) ?>"><i class="bi bi-plus-lg"></i> Nova notícia</a>
</div>

<?php if ($noticias): ?>
<div class="tabela-admin">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Título</th><th>Categoria</th><th>Autor</th><th>Status</th><th>Data</th><th class="text-end">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($noticias as $n): ?>
                <tr>
                    <td><a href="<?= e(url('noticias/ver/' . $n['id_noticia'])) ?>"><?= e($n['titulo']) ?></a></td>
                    <td><?= e($n['nome_categoria']) ?></td>
                    <td><?= e($n['autor']) ?></td>
                    <td><span class="badge text-bg-<?= e(classe_status($n['status'])) ?>"><?= e($n['status']) ?></span></td>
                    <td class="small text-nowrap"><?= e(data_br($n['data_publicacao'])) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('noticias/editar/' . $n['id_noticia'])) ?>"><i class="bi bi-pencil"></i> Editar</a>
                        <form class="d-inline" method="post" action="<?= e(url('noticias/excluir/' . $n['id_noticia'])) ?>"
                              data-confirmar="Excluir esta notícia? As avaliações e resenhas dela também serão apagadas.">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <div class="caixa text-muted">Nenhuma notícia cadastrada.</div>
<?php endif; ?>

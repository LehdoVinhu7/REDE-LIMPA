<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h3 mb-0">Categorias</h1>
    <a class="btn btn-rl" href="<?= e(url('categorias/criar')) ?>"><i class="bi bi-plus-lg"></i> Nova categoria</a>
</div>

<div class="tabela-admin">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nome</th><th>Slug</th><th>Notícias publicadas</th><th>Situação</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($categorias as $c): ?>
                <tr>
                    <td><?= e($c['nome_categoria']) ?></td>
                    <td><code><?= e($c['slug']) ?></code></td>
                    <td><?= (int) $c['total_noticias'] ?></td>
                    <td><span class="badge text-bg-<?= $c['ativo'] ? 'success' : 'secondary' ?>"><?= $c['ativo'] ? 'Ativa' : 'Inativa' ?></span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('categorias/editar/' . $c['id_categoria'])) ?>"><i class="bi bi-pencil"></i> Editar</a>
                        <form class="d-inline" method="post" action="<?= e(url('categorias/excluir/' . $c['id_categoria'])) ?>"
                              data-confirmar="Excluir a categoria &quot;<?= e($c['nome_categoria']) ?>&quot;?">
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

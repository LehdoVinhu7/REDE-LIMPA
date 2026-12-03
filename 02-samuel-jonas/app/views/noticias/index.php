<div class="container secao">
    <h1 class="h2 secao-titulo">
        <?= $categoriaAtual ? e($categoriaAtual['nome_categoria']) : 'Notícias' ?>
    </h1>
    <?php if ($categoriaAtual && $categoriaAtual['descricao']): ?>
        <p class="secao-subtitulo"><?= e($categoriaAtual['descricao']) ?></p>
    <?php endif; ?>

    <form class="row g-2 mb-3" action="<?= e(url('noticias')) ?>" method="get" role="search">
        <div class="col-sm-8 col-md-6">
            <input class="form-control" type="search" name="q" value="<?= e($busca) ?>" maxlength="100"
                   placeholder="Pesquisar por título ou conteúdo" aria-label="Pesquisar notícias">
        </div>
        <div class="col-auto">
            <button class="btn btn-rl" type="submit"><i class="bi bi-search"></i> Pesquisar</button>
        </div>
    </form>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="pilula-categoria <?= !$categoriaAtual ? 'ativa' : '' ?>" href="<?= e(url('noticias')) ?>">Todas</a>
        <?php foreach ($categorias as $categoria): ?>
            <a class="pilula-categoria <?= ($categoriaAtual && $categoriaAtual['id_categoria'] == $categoria['id_categoria']) ? 'ativa' : '' ?>"
               href="<?= e(url('noticias/categoria/' . $categoria['slug'])) ?>"><?= e($categoria['nome_categoria']) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($busca !== ''): ?>
        <p class="text-muted">Resultados para <strong><?= e($busca) ?></strong>: <?= count($noticias) ?> encontrado(s).</p>
    <?php endif; ?>

    <?php if ($noticias): ?>
        <div class="row g-4">
            <?php foreach ($noticias as $noticia): ?>
                <?php include RAIZ . '/app/views/noticias/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="caixa text-center text-muted">
            <i class="bi bi-search fs-2"></i>
            <p class="mb-0 mt-2">Nenhuma notícia encontrada. Tente outro termo ou escolha outra categoria.</p>
        </div>
    <?php endif; ?>
</div>

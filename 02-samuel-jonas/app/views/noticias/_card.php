<?php /* Card de notícia. Espera a variável $noticia. */ ?>
<div class="col-md-6 col-lg-4">
    <article class="card card-noticia h-100 shadow-sm">
        <?php if (!empty($noticia['imagem_capa'])): ?>
            <img src="<?= e(asset($noticia['imagem_capa'])) ?>" class="capa" alt="Imagem de capa: <?= e($noticia['titulo']) ?>">
        <?php else: ?>
            <div class="capa capa-placeholder" aria-hidden="true"><i class="bi bi-shield-lock"></i></div>
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
            <div class="mb-2">
                <a class="badge badge-categoria" href="<?= e(url('noticias/categoria/' . $noticia['slug_categoria'])) ?>">
                    <?= e($noticia['nome_categoria']) ?>
                </a>
            </div>
            <h3 class="h5 card-title">
                <a href="<?= e(url('noticias/ver/' . $noticia['id_noticia'])) ?>"><?= e($noticia['titulo']) ?></a>
            </h3>
            <p class="card-text text-muted small"><?= e(resumo($noticia['corpo_texto'])) ?></p>
            <div class="mt-auto small text-muted"><i class="bi bi-calendar3"></i> <?= e(data_br($noticia['data_publicacao'])) ?></div>
        </div>
    </article>
</div>

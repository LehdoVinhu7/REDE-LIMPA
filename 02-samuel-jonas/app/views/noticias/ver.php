<?php use App\Core\Auth; ?>
<div class="container secao">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= e(url()) ?>">Início</a></li>
            <li class="breadcrumb-item"><a href="<?= e(url('noticias')) ?>">Notícias</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= e($noticia['nome_categoria']) ?></li>
        </ol>
    </nav>

    <article class="artigo mx-auto">
        <?php if ($noticia['status'] !== 'Publicado'): ?>
            <div class="alert alert-warning">Esta notícia é um <strong>rascunho</strong> e só administradores podem vê-la.</div>
        <?php endif; ?>

        <a class="badge badge-categoria mb-2" href="<?= e(url('noticias/categoria/' . $noticia['slug_categoria'])) ?>"><?= e($noticia['nome_categoria']) ?></a>
        <h1 class="mb-2"><?= e($noticia['titulo']) ?></h1>
        <p class="text-muted small">
            Por <?= e($noticia['autor']) ?> &middot; <?= e(data_br($noticia['data_publicacao'])) ?>
        </p>

        <?php if (!empty($noticia['imagem_capa'])): ?>
            <img class="artigo-capa mb-4" src="<?= e(asset($noticia['imagem_capa'])) ?>" alt="Imagem de capa: <?= e($noticia['titulo']) ?>">
        <?php endif; ?>

        <div class="artigo-texto texto-quebra"><?= e($noticia['corpo_texto']) ?></div>

        <!-- Avaliação -->
        <section id="avaliacao" class="caixa mt-5">
            <h2 class="h5">Este conteúdo foi útil?</h2>
            <p class="small text-muted mb-2">
                <i class="bi bi-hand-thumbs-up"></i> <?= (int) $totais['util'] ?> acharam útil &nbsp;&middot;&nbsp;
                <i class="bi bi-hand-thumbs-down"></i> <?= (int) $totais['nao_util'] ?> não acharam útil
            </p>

            <?php if (!Auth::logado()): ?>
                <p class="mb-0"><a href="<?= e(url('usuario/login')) ?>">Entre</a> ou <a href="<?= e(url('usuario/cadastro')) ?>">crie uma conta</a> para avaliar.</p>
            <?php elseif ($votoUsuario): ?>
                <p class="mb-0 text-success"><i class="bi bi-check-circle"></i>
                    Você avaliou como <strong><?= $votoUsuario === 'util' ? 'útil' : 'não útil' ?></strong>.</p>
            <?php else: ?>
                <form method="post" action="<?= e(url('avaliacao/votar')) ?>" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_noticia" value="<?= (int) $noticia['id_noticia'] ?>">
                    <button class="btn btn-outline-success" name="tipo_voto" value="util" type="submit"><i class="bi bi-hand-thumbs-up"></i> Útil</button>
                    <button class="btn btn-outline-secondary" name="tipo_voto" value="nao_util" type="submit"><i class="bi bi-hand-thumbs-down"></i> Não útil</button>
                </form>
            <?php endif; ?>
        </section>

        <!-- Resenhas -->
        <section id="resenhas" class="mt-4">
            <h2 class="h5">Resenhas (<?= count($resenhas) ?>)</h2>

            <?php foreach ($resenhas as $resenha): ?>
                <div class="caixa mb-2">
                    <div class="small text-muted mb-1"><i class="bi bi-person-circle"></i> <?= e($resenha['autor']) ?> &middot; <?= e(data_br($resenha['data_envio'])) ?></div>
                    <div class="texto-quebra"><?= e($resenha['texto_resenha']) ?></div>
                </div>
            <?php endforeach; ?>
            <?php if (!$resenhas): ?>
                <p class="text-muted">Ainda não há resenhas aprovadas. Seja a primeira pessoa a comentar.</p>
            <?php endif; ?>

            <?php if (Auth::logado() && $noticia['status'] === 'Publicado'): ?>
                <form method="post" action="<?= e(url('resenha/enviar')) ?>" class="caixa mt-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_noticia" value="<?= (int) $noticia['id_noticia'] ?>">
                    <label class="form-label fw-semibold" for="texto_resenha">Escreva sua resenha</label>
                    <textarea class="form-control" id="texto_resenha" name="texto_resenha" rows="3" minlength="10" maxlength="1000"
                              data-contador="contador-resenha" required></textarea>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">Passa por moderação antes de aparecer. <span id="contador-resenha"></span></small>
                        <button class="btn btn-rl" type="submit">Enviar resenha</button>
                    </div>
                </form>
            <?php elseif (!Auth::logado()): ?>
                <p class="mt-3"><a href="<?= e(url('usuario/login')) ?>">Entre na sua conta</a> para escrever uma resenha.</p>
            <?php endif; ?>
        </section>
    </article>
</div>

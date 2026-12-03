<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h1>Uma internet mais segura começa com informação.</h1>
                <p class="lead my-3">O REDELIMPA.COM reúne conteúdo educativo sobre crimes cibernéticos, orientações de prevenção
                   e os canais oficiais para denunciar. Denunciar é um ato de cidadania digital.</p>
                <a class="btn btn-rl btn-lg me-2 mb-2" href="<?= e(url('noticias')) ?>">Ler as notícias</a>
                <a class="btn btn-denuncia btn-lg mb-2" href="<?= e(url('pagina/denuncia')) ?>"><i class="bi bi-megaphone"></i> Como denunciar</a>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <i class="bi bi-shield-check hero-escudo" aria-hidden="true"></i>
            </div>
        </div>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap">
            <div>
                <h2 class="secao-titulo">Notícias recentes</h2>
                <p class="secao-subtitulo">Conteúdos para reconhecer golpes, proteger seus dados e saber o que fazer.</p>
            </div>
            <a class="btn btn-outline-rl mb-3" href="<?= e(url('noticias')) ?>">Ver todas</a>
        </div>

        <?php if ($recentes): ?>
            <div class="row g-4">
                <?php foreach ($recentes as $noticia): ?>
                    <?php include RAIZ . '/app/views/noticias/_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted">Ainda não há notícias publicadas.</p>
        <?php endif; ?>
    </div>
</section>

<section class="secao faixa-clara">
    <div class="container">
        <h2 class="secao-titulo">Explore por categoria</h2>
        <p class="secao-subtitulo">Escolha o assunto que mais interessa para você.</p>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($categorias as $categoria): ?>
                <a class="pilula-categoria" href="<?= e(url('noticias/categoria/' . $categoria['slug'])) ?>">
                    <?= e($categoria['nome_categoria']) ?>
                    <span class="badge text-bg-light"><?= (int) $categoria['total_noticias'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="secao">
    <div class="container">
        <h2 class="secao-titulo">Segurança digital em 3 hábitos</h2>
        <p class="secao-subtitulo">Medidas simples que reduzem muito o risco de cair em golpes.</p>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="dica">
                    <i class="bi bi-key" aria-hidden="true"></i>
                    <h3 class="h6 mt-2">Senhas únicas e verificação em duas etapas</h3>
                    <p class="small mb-0">Use uma senha diferente para cada serviço e ative a segunda etapa de confirmação.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dica">
                    <i class="bi bi-link-45deg" aria-hidden="true"></i>
                    <h3 class="h6 mt-2">Desconfie de links e urgência</h3>
                    <p class="small mb-0">Mensagens que pedem pressa ou códigos são sinal de golpe. Confirme pelo canal oficial.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dica">
                    <i class="bi bi-camera" aria-hidden="true"></i>
                    <h3 class="h6 mt-2">Guarde as provas</h3>
                    <p class="small mb-0">Prints, links e comprovantes ajudam na investigação. Não apague a conversa.</p>
                </div>
            </div>
        </div>
        <p class="mt-3 mb-0"><a href="<?= e(url('pagina/cidadania')) ?>">Saiba mais sobre cidadania digital</a> ou
           <a href="<?= e(url('pagina/crimes')) ?>">conheça os principais crimes cibernéticos</a>.</p>
    </div>
</section>

<section class="secao faixa-clara">
    <div class="container">
        <h2 class="secao-titulo">Canais oficiais de denúncia</h2>
        <p class="secao-subtitulo">Foi vítima ou presenciou um crime na internet? Estes são os caminhos oficiais.</p>
        <div class="row g-3">
            <?php foreach ($canais as $canal): ?>
                <div class="col-md-4">
                    <div class="canal">
                        <i class="bi <?= e($canal['icone']) ?>" aria-hidden="true"></i>
                        <h3 class="h5 mt-2"><?= e($canal['nome']) ?></h3>
                        <p class="small text-muted"><?= e($canal['uso']) ?></p>
                        <a class="btn btn-sm btn-outline-rl" href="<?= e($canal['url']) ?>" target="_blank" rel="noopener noreferrer">Acessar o canal</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a class="d-inline-block mt-3" href="<?= e(url('pagina/denuncia')) ?>">Ver todos os canais</a>
    </div>
</section>

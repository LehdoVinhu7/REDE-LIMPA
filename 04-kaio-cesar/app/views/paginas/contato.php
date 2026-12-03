<?php $emailContato = 'contato@redelimpa.example'; // troque pelo e-mail real do grupo ?>
<div class="container secao">
    <div class="row g-4">
        <div class="col-lg-5">
            <h1 class="secao-titulo">Contato</h1>
            <p class="secao-subtitulo">Dúvidas, sugestões de conteúdo ou correções? Fale com a equipe.</p>
            <div class="caixa">
                <p class="mb-2"><i class="bi bi-envelope"></i> <a href="mailto:<?= e($emailContato) ?>"><?= e($emailContato) ?></a></p>
                <p class="mb-2"><i class="bi bi-geo-alt"></i> Instituto Federal Baiano &ndash; Campus Guanambi, Guanambi/BA</p>
                <p class="mb-0 small text-muted">Se você é vítima de crime, não use este contato: veja os
                    <a href="<?= e(url('pagina/denuncia')) ?>">canais oficiais de denúncia</a>.</p>
            </div>
        </div>
        <div class="col-lg-7">
            <form id="form-contato" class="caixa" data-email="<?= e($emailContato) ?>">
                <div class="mb-3">
                    <label class="form-label" for="nome">Seu nome</label>
                    <input class="form-control" id="nome" name="nome" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="assunto">Assunto</label>
                    <input class="form-control" id="assunto" name="assunto" maxlength="120" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="mensagem">Mensagem</label>
                    <textarea class="form-control" id="mensagem" name="mensagem" rows="5" maxlength="1500" required></textarea>
                </div>
                <button class="btn btn-rl" type="submit"><i class="bi bi-send"></i> Abrir meu e-mail com a mensagem</button>
                <div class="form-text">A mensagem é aberta no seu programa de e-mail. Nada é salvo no site.</div>
            </form>
        </div>
    </div>
</div>

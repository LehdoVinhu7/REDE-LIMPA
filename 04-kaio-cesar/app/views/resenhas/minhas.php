<div class="container secao">
    <h1 class="h2 secao-titulo">Minhas resenhas</h1>
    <p class="secao-subtitulo">Acompanhe o status de moderação de cada resenha enviada.</p>

    <?php if ($resenhas): ?>
        <div class="tabela-admin">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Notícia</th><th>Resenha</th><th>Enviada em</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($resenhas as $r): ?>
                        <tr>
                            <td><a href="<?= e(url('noticias/ver/' . $r['id_noticia'])) ?>"><?= e($r['titulo']) ?></a></td>
                            <td class="texto-quebra"><?= e(resumo($r['texto_resenha'], 120)) ?></td>
                            <td class="small text-nowrap"><?= e(data_br($r['data_envio'])) ?></td>
                            <td><span class="badge text-bg-<?= e(classe_status($r['status_moderacao'])) ?>"><?= e($r['status_moderacao']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="caixa text-muted">Você ainda não enviou resenhas. Abra uma <a href="<?= e(url('noticias')) ?>">notícia</a> e compartilhe sua opinião.</div>
    <?php endif; ?>
</div>

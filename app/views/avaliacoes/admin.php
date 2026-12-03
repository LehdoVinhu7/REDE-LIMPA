<h1 class="h3 mb-3">Avaliações</h1>

<h2 class="h5">Resumo por notícia</h2>
<?php if ($resumo): ?>
<div class="tabela-admin mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Notícia</th><th class="text-center">Úteis</th><th class="text-center">Não úteis</th></tr></thead>
            <tbody>
            <?php foreach ($resumo as $r): ?>
                <tr>
                    <td><a href="<?= e(url('noticias/ver/' . $r['id_noticia'])) ?>"><?= e($r['titulo']) ?></a></td>
                    <td class="text-center"><span class="badge text-bg-success"><?= (int) $r['util'] ?></span></td>
                    <td class="text-center"><span class="badge text-bg-secondary"><?= (int) $r['nao_util'] ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <div class="caixa text-muted mb-4">Ainda não há avaliações.</div>
<?php endif; ?>

<h2 class="h5">Todas as avaliações</h2>
<?php if ($avaliacoes): ?>
<div class="tabela-admin">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Data</th><th>Usuário</th><th>Notícia</th><th>Voto</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($avaliacoes as $a): ?>
                <tr>
                    <td class="small text-nowrap"><?= e(data_br($a['data_voto'])) ?></td>
                    <td><?= e($a['usuario']) ?></td>
                    <td><?= e(resumo($a['titulo'], 50)) ?></td>
                    <td><?= $a['tipo_voto'] === 'util' ? 'Útil' : 'Não útil' ?></td>
                    <td class="small"><?= e($a['ip_origem']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

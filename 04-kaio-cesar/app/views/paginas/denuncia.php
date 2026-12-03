<div class="container secao">
    <h1 class="secao-titulo">Canais oficiais de denúncia</h1>
    <p class="secao-subtitulo">Escolha o canal conforme o tipo de ocorrência. Em caso de risco imediato, procure a polícia.</p>

    <div class="row g-3">
        <?php foreach ($canais as $canal): ?>
            <div class="col-md-6 col-lg-4">
                <div class="canal">
                    <i class="bi <?= e($canal['icone']) ?>" aria-hidden="true"></i>
                    <h2 class="h5 mt-2"><?= e($canal['nome']) ?></h2>
                    <p class="small"><?= e($canal['descricao']) ?></p>
                    <p class="small text-muted"><strong>Quando usar:</strong> <?= e($canal['uso']) ?></p>
                    <a class="btn btn-sm btn-denuncia" href="<?= e($canal['url']) ?>" target="_blank" rel="noopener noreferrer">
                        <?= str_starts_with($canal['url'], 'tel:') ? 'Ligar 100' : 'Acessar o canal' ?>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="caixa mt-4">
        <h2 class="h5">Antes de denunciar, reúna:</h2>
        <p class="mb-0 small">capturas de tela, endereços (links) e nomes de perfil, valores, datas e horários, comprovantes de pagamento e o número da conta ou chave PIX usada no golpe.</p>
    </div>
</div>

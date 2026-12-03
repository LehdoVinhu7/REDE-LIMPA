<div class="container secao text-center">
    <p class="display-1 fw-bold text-secondary mb-0"><?= (int) $codigo ?></p>
    <h1 class="h3"><?= e($titulo) ?></h1>
    <p class="text-muted"><?= e($mensagem) ?></p>
    <a class="btn btn-rl" href="<?= e(url()) ?>"><i class="bi bi-house"></i> Voltar ao início</a>
</div>

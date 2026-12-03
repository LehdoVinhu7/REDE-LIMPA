<?php
$acao = $modo === 'criar' ? url('noticias/criar') : url('noticias/editar/' . $id);
?>
<h1 class="h3 mb-3"><?= $modo === 'criar' ? 'Nova notícia' : 'Editar notícia' ?></h1>

<form class="caixa" method="post" action="<?= e($acao) ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label" for="titulo">Título</label>
        <input class="form-control <?= isset($erros['titulo']) ? 'is-invalid' : '' ?>" id="titulo" name="titulo"
               value="<?= e($dados['titulo']) ?>" maxlength="200" required>
        <div class="invalid-feedback"><?= e($erros['titulo'] ?? '') ?></div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label" for="id_categoria">Categoria</label>
            <select class="form-select <?= isset($erros['id_categoria']) ? 'is-invalid' : '' ?>" id="id_categoria" name="id_categoria" required>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= (int) $c['id_categoria'] ?>" <?= (int) $dados['id_categoria'] === (int) $c['id_categoria'] ? 'selected' : '' ?>>
                        <?= e($c['nome_categoria']) ?><?= $c['ativo'] ? '' : ' (inativa)' ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= e($erros['id_categoria'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="status">Status</label>
            <select class="form-select <?= isset($erros['status']) ? 'is-invalid' : '' ?>" id="status" name="status">
                <?php foreach (['Rascunho', 'Publicado'] as $s): ?>
                    <option value="<?= e($s) ?>" <?= $dados['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= e($erros['status'] ?? '') ?></div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="corpo_texto">Texto</label>
        <textarea class="form-control <?= isset($erros['corpo_texto']) ? 'is-invalid' : '' ?>" id="corpo_texto" name="corpo_texto"
                  rows="12" required><?= e($dados['corpo_texto']) ?></textarea>
        <div class="form-text">Use uma linha em branco para separar os parágrafos.</div>
        <div class="invalid-feedback"><?= e($erros['corpo_texto'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="imagem_capa">Imagem de capa (JPG, PNG ou WEBP, até 2 MB)</label>
        <?php if ($capaAtual): ?>
            <div class="mb-2">
                <img src="<?= e(asset($capaAtual)) ?>" alt="Capa atual" style="max-height:120px" class="rounded border">
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" id="remover_capa" name="remover_capa" value="1">
                    <label class="form-check-label" for="remover_capa">Remover a capa atual</label>
                </div>
            </div>
        <?php endif; ?>
        <input class="form-control <?= isset($erros['imagem_capa']) ? 'is-invalid' : '' ?>" type="file" id="imagem_capa" name="imagem_capa"
               accept="image/jpeg,image/png,image/webp">
        <div class="invalid-feedback"><?= e($erros['imagem_capa'] ?? '') ?></div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-rl" type="submit"><i class="bi bi-check-lg"></i> Salvar</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('noticias/admin')) ?>">Cancelar</a>
    </div>
</form>

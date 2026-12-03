<?php $acao = $modo === 'criar' ? url('categorias/criar') : url('categorias/editar/' . $id); ?>
<h1 class="h3 mb-3"><?= $modo === 'criar' ? 'Nova categoria' : 'Editar categoria' ?></h1>

<form class="caixa" method="post" action="<?= e($acao) ?>" novalidate style="max-width: 640px">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="nome_categoria">Nome</label>
        <input class="form-control <?= isset($erros['nome_categoria']) ? 'is-invalid' : '' ?>" id="nome_categoria" name="nome_categoria"
               value="<?= e($dados['nome_categoria']) ?>" maxlength="50" required>
        <div class="invalid-feedback"><?= e($erros['nome_categoria'] ?? '') ?></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="descricao">Descrição (opcional)</label>
        <textarea class="form-control <?= isset($erros['descricao']) ? 'is-invalid' : '' ?>" id="descricao" name="descricao" rows="3"
                  maxlength="500"><?= e($dados['descricao']) ?></textarea>
        <div class="invalid-feedback"><?= e($erros['descricao'] ?? '') ?></div>
    </div>
    <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1" <?= $dados['ativo'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="ativo">Categoria ativa (aparece no site e nos formulários)</label>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-rl" type="submit"><i class="bi bi-check-lg"></i> Salvar</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('categorias')) ?>">Cancelar</a>
    </div>
</form>

<?php use App\Core\Auth; ?>
<h1 class="h3 mb-3">Usuários</h1>

<div class="tabela-admin">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nome</th><th>E-mail</th><th>Cadastro</th><th>Nível de acesso</th><th class="text-end">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <?php $ehEu = (int) $u['id_usuario'] === Auth::id(); ?>
                <tr>
                    <td><?= e($u['nome']) ?> <?= $ehEu ? '<span class="badge text-bg-info">você</span>' : '' ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td class="small text-nowrap"><?= e(data_br($u['data_cadastro'])) ?></td>
                    <td>
                        <form class="d-flex gap-1" method="post" action="<?= e(url('usuario/nivel/' . $u['id_usuario'])) ?>">
                            <?= csrf_field() ?>
                            <select class="form-select form-select-sm" name="nivel_acesso" aria-label="Nível de <?= e($u['nome']) ?>" <?= $ehEu ? 'disabled' : '' ?>>
                                <option value="usuario" <?= $u['nivel_acesso'] === 'usuario' ? 'selected' : '' ?>>Usuário</option>
                                <option value="admin" <?= $u['nivel_acesso'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                            </select>
                            <?php if (!$ehEu): ?><button class="btn btn-sm btn-outline-primary" type="submit">Salvar</button><?php endif; ?>
                        </form>
                    </td>
                    <td class="text-end">
                        <?php if (!$ehEu): ?>
                            <form class="d-inline" method="post" action="<?= e(url('usuario/excluir/' . $u['id_usuario'])) ?>"
                                  data-confirmar="Excluir o usuário &quot;<?= e($u['nome']) ?>&quot;? Avaliações e resenhas dele também serão apagadas.">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Excluir</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

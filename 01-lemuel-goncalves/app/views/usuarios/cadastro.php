<div class="container secao">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="caixa">
                <h1 class="h3 mb-1">Criar conta</h1>
                <p class="text-muted small">Com uma conta você avalia notícias e envia resenhas.</p>

                <form method="post" action="<?= e(url('usuario/cadastro')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="nome">Nome</label>
                        <input class="form-control <?= isset($erros['nome']) ? 'is-invalid' : '' ?>" id="nome" name="nome"
                               value="<?= e($dados['nome']) ?>" maxlength="100" autocomplete="name" required>
                        <div class="invalid-feedback"><?= e($erros['nome'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control <?= isset($erros['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email"
                               value="<?= e($dados['email']) ?>" maxlength="150" autocomplete="email" required>
                        <div class="invalid-feedback"><?= e($erros['email'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="senha">Senha</label>
                        <input class="form-control <?= isset($erros['senha']) ? 'is-invalid' : '' ?>" type="password" id="senha" name="senha"
                               minlength="8" autocomplete="new-password" required>
                        <div class="form-text">Mínimo de 8 caracteres.</div>
                        <div class="invalid-feedback"><?= e($erros['senha'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="confirmar_senha">Confirmar senha</label>
                        <input class="form-control <?= isset($erros['confirmar_senha']) ? 'is-invalid' : '' ?>" type="password"
                               id="confirmar_senha" name="confirmar_senha" autocomplete="new-password" required>
                        <div class="invalid-feedback"><?= e($erros['confirmar_senha'] ?? '') ?></div>
                    </div>
                    <button class="btn btn-rl w-100" type="submit">Criar conta</button>
                </form>
                <p class="small text-center mt-3 mb-0">Já tem conta? <a href="<?= e(url('usuario/login')) ?>">Entrar</a></p>
            </div>
        </div>
    </div>
</div>

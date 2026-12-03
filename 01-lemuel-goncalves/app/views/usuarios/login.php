<div class="container secao">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="caixa">
                <h1 class="h3 mb-3">Entrar</h1>

                <?php if (isset($erros['login'])): ?>
                    <div class="alert alert-danger"><?= e($erros['login']) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= e(url('usuario/login')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control <?= isset($erros['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email"
                               value="<?= e($email) ?>" autocomplete="email" required>
                        <div class="invalid-feedback"><?= e($erros['email'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="senha">Senha</label>
                        <input class="form-control <?= isset($erros['senha']) ? 'is-invalid' : '' ?>" type="password" id="senha" name="senha"
                               autocomplete="current-password" required>
                        <div class="invalid-feedback"><?= e($erros['senha'] ?? '') ?></div>
                    </div>
                    <button class="btn btn-rl w-100" type="submit">Entrar</button>
                </form>
                <p class="small text-center mt-3 mb-0">Não tem conta? <a href="<?= e(url('usuario/cadastro')) ?>">Cadastre-se</a></p>
            </div>
        </div>
    </div>
</div>

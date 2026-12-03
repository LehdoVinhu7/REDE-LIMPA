</main>

<footer class="rodape mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h2 class="fw-bold"><i class="bi bi-shield-check"></i> REDELIMPA.COM</h2>
                <p class="small mb-0">Plataforma informativa sobre cidadania digital, crimes cibernéticos e segurança na internet.
                   Informação confiável e acesso rápido aos canais oficiais de denúncia.</p>
            </div>
            <div class="col-6 col-md-3">
                <h2>Navegue</h2>
                <ul class="list-unstyled small mb-0">
                    <li><a href="<?= e(url('noticias')) ?>">Notícias</a></li>
                    <li><a href="<?= e(url('pagina/cidadania')) ?>">Cidadania digital</a></li>
                    <li><a href="<?= e(url('pagina/crimes')) ?>">Crimes cibernéticos</a></li>
                    <li><a href="<?= e(url('pagina/denuncia')) ?>">Canais de denúncia</a></li>
                    <li><a href="<?= e(url('pagina/contato')) ?>">Contato</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h2>Projeto</h2>
                <p class="small mb-0">Instituto Federal Baiano &ndash; Campus Guanambi<br>
                   Curso Técnico em Informática para Internet<br>
                   Lemuel Gonçalves, Samuel Jonas, Heverton Nunes e Kaio César</p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="small text-center mb-0">&copy; <?= date('Y') ?> REDELIMPA.COM &ndash; Projeto acadêmico, sem fins comerciais.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>

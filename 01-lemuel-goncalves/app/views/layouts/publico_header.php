<?php
use App\Core\Auth;
use App\Core\Flash;

$usuarioLogado = Auth::usuario();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'Início') ?> | REDELIMPA.COM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-rl sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= e(url()) ?>">
            <i class="bi bi-shield-check text-success"></i> REDE<span class="marca-limpa">LIMPA</span>.COM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= e(url()) ?>">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('noticias')) ?>">Notícias</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('pagina/cidadania')) ?>">Cidadania digital</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('pagina/crimes')) ?>">Crimes cibernéticos</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('pagina/contato')) ?>">Contato</a></li>
            </ul>

            <form class="d-flex me-lg-3 mb-2 mb-lg-0" role="search" action="<?= e(url('noticias')) ?>" method="get">
                <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Pesquisar conteúdos"
                       aria-label="Pesquisar conteúdos" maxlength="100">
                <button class="btn btn-sm btn-outline-light" type="submit" aria-label="Pesquisar"><i class="bi bi-search"></i></button>
            </form>

            <a class="btn btn-sm btn-denuncia me-lg-2 mb-2 mb-lg-0" href="<?= e(url('pagina/denuncia')) ?>">
                <i class="bi bi-megaphone"></i> Denuncie
            </a>

            <?php if ($usuarioLogado): ?>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?= e(strtok($usuarioLogado['nome'], ' ')) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (Auth::ehAdmin()): ?>
                            <li><a class="dropdown-item" href="<?= e(url('admin')) ?>"><i class="bi bi-speedometer2"></i> Painel administrativo</a></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="<?= e(url('resenha/minhas')) ?>"><i class="bi bi-chat-square-text"></i> Minhas resenhas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= e(url('usuario/logout')) ?>">
                                <?= csrf_field() ?>
                                <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> Sair</button>
                            </form>
                        </li>
                    </ul>
                </div>
            <?php else: ?>
                <a class="btn btn-sm btn-outline-light me-2" href="<?= e(url('usuario/login')) ?>">Entrar</a>
                <a class="btn btn-sm btn-rl" href="<?= e(url('usuario/cadastro')) ?>">Criar conta</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <?php $mensagens = Flash::obter(); ?>
    <?php if ($mensagens): ?>
        <div class="container mt-3">
            <?php foreach ($mensagens as $m): ?>
                <div class="alert alert-<?= e($m['tipo']) ?> alert-dismissible fade show" role="alert">
                    <?= e($m['msg']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

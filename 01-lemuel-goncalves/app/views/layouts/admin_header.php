<?php
use App\Core\Auth;
use App\Core\Flash;

$menu = $menu ?? '';
$itensMenu = [
    'painel'     => ['admin',            'bi-speedometer2',   'Painel'],
    'noticias'   => ['noticias/admin',   'bi-newspaper',      'Notícias'],
    'categorias' => ['categorias',       'bi-tags',           'Categorias'],
    'usuarios'   => ['usuario/admin',    'bi-people',         'Usuários'],
    'avaliacoes' => ['avaliacao/admin',  'bi-hand-thumbs-up', 'Avaliações'],
    'resenhas'   => ['resenha/moderar',  'bi-chat-square-text', 'Resenhas'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'Painel') ?> | Administração REDELIMPA</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-xl-2 admin-sidebar p-3" aria-label="Menu administrativo">
            <a class="d-block text-white text-decoration-none fw-bold mb-3 fs-5" href="<?= e(url('admin')) ?>" style="font-family:'Sora',sans-serif">
                <i class="bi bi-shield-check text-success"></i> REDE<span style="color:#5fe0b0">LIMPA</span>
                <small class="d-block fs-6 fw-normal text-white-50">Administração</small>
            </a>
            <ul class="nav nav-pills flex-md-column gap-1">
                <?php foreach ($itensMenu as $chave => [$caminho, $icone, $rotulo]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $menu === $chave ? 'active' : '' ?>" href="<?= e(url($caminho)) ?>">
                            <i class="bi <?= e($icone) ?>"></i> <?= e($rotulo) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <hr class="border-secondary">
            <a class="nav-link text-white-50 px-2 small" href="<?= e(url()) ?>"><i class="bi bi-box-arrow-up-right"></i> Ver o site</a>
            <form method="post" action="<?= e(url('usuario/logout')) ?>" class="px-2">
                <?= csrf_field() ?>
                <button class="btn btn-link text-white-50 p-0 small text-decoration-none" type="submit">
                    <i class="bi bi-box-arrow-right"></i> Sair (<?= e(strtok(Auth::usuario()['nome'] ?? '', ' ')) ?>)
                </button>
            </form>
        </nav>

        <main class="col-md-9 col-xl-10 p-3 p-lg-4">
            <?php foreach (Flash::obter() as $m): ?>
                <div class="alert alert-<?= e($m['tipo']) ?> alert-dismissible fade show" role="alert">
                    <?= e($m['msg']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endforeach; ?>

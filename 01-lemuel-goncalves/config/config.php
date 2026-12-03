<?php
// Configurações do banco. Ajuste conforme o MySQL de cada máquina
// (ou defina as variáveis de ambiente DB_HOST, DB_NAME, DB_USER e DB_PASS).
return [
    'host'    => getenv('DB_HOST') ?: 'localhost',
    'porta'   => getenv('DB_PORT') ?: '3306',
    'banco'   => getenv('DB_NAME') ?: 'redelimpa',
    'usuario' => getenv('DB_USER') ?: 'root',
    'senha'   => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
];

<?php

namespace Config;

use PDO;
use PDOException;

/**
 * Conexão única com o MySQL via PDO.
 * Todos os Models obtêm a conexão por aqui.
 */
class Database
{
    private static ?PDO $conexao = null;

    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $c = require __DIR__ . '/config.php';
            $dsn = "mysql:host={$c['host']};port={$c['porta']};dbname={$c['banco']};charset=utf8mb4";

            try {
                self::$conexao = new PDO($dsn, $c['usuario'], $c['senha'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erros viram exceções
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statements reais
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Não foi possível conectar ao banco de dados. Verifique config/config.php.');
            }
        }

        return self::$conexao;
    }
}

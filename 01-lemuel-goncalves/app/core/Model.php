<?php

namespace App\Core;

use Config\Database;
use PDO;

/** Model base: guarda a conexão PDO usada pelas classes filhas. */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConexao();
    }
}

<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model de usuários - responsável: Lemuel Gonçalves.
 */
class Usuario extends Model
{
    public function criar(string $nome, string $email, string $senha, string $nivel = 'usuario'): int
    {
        $sql = "INSERT INTO usuarios (nome, email, senha_hash, nivel_acesso)
                VALUES (:nome, :email, :senha, :nivel)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nome'  => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
            'nivel' => $nivel,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function buscarPorEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id_usuario = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Confere e-mail e senha. Retorna o usuário ou null. */
    public function autenticar(string $email, string $senha): ?array
    {
        $usuario = $this->buscarPorEmail($email);
        if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
            return $usuario;
        }
        return null;
    }

    public function emailExiste(string $email): bool
    {
        return $this->buscarPorEmail($email) !== null;
    }

    public function listar(): array
    {
        $sql = "SELECT id_usuario, nome, email, nivel_acesso, data_cadastro
                FROM usuarios ORDER BY nome";
        return $this->db->query($sql)->fetchAll();
    }

    public function atualizarNivel(int $id, string $nivel): bool
    {
        $stmt = $this->db->prepare("UPDATE usuarios SET nivel_acesso = :nivel WHERE id_usuario = :id");
        return $stmt->execute(['nivel' => $nivel, 'id' => $id]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id_usuario = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
    }
}

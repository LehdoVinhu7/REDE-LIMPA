<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model de categorias - responsável: Lemuel Gonçalves.
 */
class Categoria extends Model
{
    /** Lista categorias. $apenasAtivas = true para o site público e formulários. */
    public function listar(bool $apenasAtivas = false): array
    {
        $sql = "SELECT * FROM categorias" . ($apenasAtivas ? " WHERE ativo = 1" : "") . " ORDER BY nome_categoria";
        return $this->db->query($sql)->fetchAll();
    }

    /** Categorias com a quantidade de notícias publicadas em cada uma. */
    public function listarComContagem(bool $apenasAtivas = false): array
    {
        $sql = "SELECT c.*, COUNT(n.id_noticia) AS total_noticias
                FROM categorias c
                LEFT JOIN noticias n ON n.id_categoria = c.id_categoria AND n.status = 'Publicado'"
             . ($apenasAtivas ? " WHERE c.ativo = 1" : "")
             . " GROUP BY c.id_categoria ORDER BY c.nome_categoria";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id_categoria = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function buscarPorSlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch() ?: null;
    }

    public function criar(string $nome, ?string $descricao, string $slug): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO categorias (nome_categoria, descricao, slug) VALUES (:nome, :descricao, :slug)"
        );
        $stmt->execute(['nome' => $nome, 'descricao' => $descricao, 'slug' => $slug]);
        return (int) $this->db->lastInsertId();
    }

    public function atualizar(int $id, string $nome, ?string $descricao, string $slug, int $ativo): bool
    {
        $sql = "UPDATE categorias
                SET nome_categoria = :nome, descricao = :descricao, slug = :slug, ativo = :ativo
                WHERE id_categoria = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nome' => $nome, 'descricao' => $descricao, 'slug' => $slug, 'ativo' => $ativo, 'id' => $id,
        ]);
    }

    /** Falha (PDOException 23000) se ainda existirem notícias na categoria. */
    public function excluir(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id_categoria = :id");
        return $stmt->execute(['id' => $id]);
    }

    /** Verifica nome ou slug repetido; $ignorarId serve para a edição. */
    public function nomeOuSlugExiste(string $nome, string $slug, int $ignorarId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM categorias
                WHERE (nome_categoria = :nome OR slug = :slug) AND id_categoria <> :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['nome' => $nome, 'slug' => $slug, 'id' => $ignorarId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
    }
}

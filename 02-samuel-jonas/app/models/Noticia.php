<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model de notícias - responsável: Samuel Jonas.
 */
class Noticia extends Model
{
    // Consulta base: notícia + nome da categoria + nome do autor
    private const SELECT = "SELECT n.id_noticia, n.id_usuario, n.id_categoria, n.titulo, n.corpo_texto,
                                   n.imagem_capa, n.status, n.data_publicacao,
                                   c.nome_categoria, c.slug AS slug_categoria, u.nome AS autor
                            FROM noticias n
                            JOIN categorias c ON c.id_categoria = n.id_categoria
                            JOIN usuarios u   ON u.id_usuario   = n.id_usuario";

    /** Notícias publicadas, com filtro opcional por categoria (slug) e por texto. */
    public function listarPublicadas(?string $slugCategoria = null, ?string $busca = null, ?int $limite = null): array
    {
        $sql    = self::SELECT . " WHERE n.status = 'Publicado'";
        $params = [];

        if ($slugCategoria) {
            $sql .= " AND c.slug = :slug";
            $params['slug'] = $slugCategoria;
        }
        if ($busca) {
            $sql .= " AND (n.titulo LIKE :busca1 OR n.corpo_texto LIKE :busca2)";
            $termo = '%' . addcslashes($busca, '%_\\') . '%';
            $params['busca1'] = $termo;
            $params['busca2'] = $termo;
        }

        $sql .= " ORDER BY n.data_publicacao DESC, n.id_noticia DESC";
        if ($limite) {
            $sql .= " LIMIT " . (int) $limite;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Todas as notícias (rascunhos inclusive) para o painel administrativo. */
    public function listarTodas(): array
    {
        return $this->db->query(self::SELECT . " ORDER BY n.data_publicacao DESC, n.id_noticia DESC")->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . " WHERE n.id_noticia = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function criar(array $dados): int
    {
        $sql = "INSERT INTO noticias (id_usuario, id_categoria, titulo, corpo_texto, imagem_capa, status)
                VALUES (:id_usuario, :id_categoria, :titulo, :corpo_texto, :imagem_capa, :status)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_usuario'   => $dados['id_usuario'],
            'id_categoria' => $dados['id_categoria'],
            'titulo'       => $dados['titulo'],
            'corpo_texto'  => $dados['corpo_texto'],
            'imagem_capa'  => $dados['imagem_capa'],
            'status'       => $dados['status'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Atualiza a notícia. Quando um rascunho é publicado pela primeira vez,
     * a data de publicação passa a ser a data atual.
     * (data_publicacao vem antes de status no SET, para comparar com o status antigo)
     */
    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE noticias
                SET data_publicacao = IF(:status_novo = 'Publicado' AND status = 'Rascunho', NOW(), data_publicacao),
                    id_categoria = :id_categoria,
                    titulo       = :titulo,
                    corpo_texto  = :corpo_texto,
                    imagem_capa  = :imagem_capa,
                    status       = :status
                WHERE id_noticia = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'status_novo'  => $dados['status'],
            'id_categoria' => $dados['id_categoria'],
            'titulo'       => $dados['titulo'],
            'corpo_texto'  => $dados['corpo_texto'],
            'imagem_capa'  => $dados['imagem_capa'],
            'status'       => $dados['status'],
            'id'           => $id,
        ]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM noticias WHERE id_noticia = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function contar(?string $status = null): int
    {
        if ($status) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM noticias WHERE status = :status");
            $stmt->execute(['status' => $status]);
            return (int) $stmt->fetchColumn();
        }
        return (int) $this->db->query("SELECT COUNT(*) FROM noticias")->fetchColumn();
    }
}

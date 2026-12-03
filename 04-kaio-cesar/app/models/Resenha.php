<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model de resenhas - responsável: Kaio César.
 * Toda resenha nasce 'Pendente' (padrão do banco) e só aparece após aprovação.
 */
class Resenha extends Model
{
    public function criar(int $idUsuario, int $idNoticia, string $texto): int
    {
        $sql = "INSERT INTO resenhas (id_usuario, id_noticia, texto_resenha)
                VALUES (:usuario, :noticia, :texto)";
        $this->db->prepare($sql)->execute([
            'usuario' => $idUsuario, 'noticia' => $idNoticia, 'texto' => $texto,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** Resenhas aprovadas de uma notícia (aparecem para o público). */
    public function listarAprovadasPorNoticia(int $idNoticia): array
    {
        $sql = "SELECT r.id_resenha, r.texto_resenha, r.data_envio, u.nome AS autor
                FROM resenhas r
                JOIN usuarios u ON u.id_usuario = r.id_usuario
                WHERE r.id_noticia = :id AND r.status_moderacao = 'Aprovado'
                ORDER BY r.data_envio DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idNoticia]);
        return $stmt->fetchAll();
    }

    /** Resenhas do usuário, com o status de moderação de cada uma. */
    public function listarPorUsuario(int $idUsuario): array
    {
        $sql = "SELECT r.id_resenha, r.texto_resenha, r.status_moderacao, r.data_envio,
                       n.id_noticia, n.titulo
                FROM resenhas r
                JOIN noticias n ON n.id_noticia = r.id_noticia
                WHERE r.id_usuario = :id
                ORDER BY r.data_envio DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idUsuario]);
        return $stmt->fetchAll();
    }

    /** Lista para moderação; $status filtra (Pendente, Aprovado, Rejeitado) ou null para todas. */
    public function listarParaModeracao(?string $status = null): array
    {
        $sql = "SELECT r.id_resenha, r.texto_resenha, r.status_moderacao, r.data_envio,
                       u.nome AS autor, n.id_noticia, n.titulo
                FROM resenhas r
                JOIN usuarios u ON u.id_usuario = r.id_usuario
                JOIN noticias n ON n.id_noticia = r.id_noticia"
             . ($status ? " WHERE r.status_moderacao = :status" : "")
             . " ORDER BY r.data_envio DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($status ? ['status' => $status] : []);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM resenhas WHERE id_resenha = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function alterarStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE resenhas SET status_moderacao = :status WHERE id_resenha = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM resenhas WHERE id_resenha = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function contar(?string $status = null): int
    {
        if ($status) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM resenhas WHERE status_moderacao = :status");
            $stmt->execute(['status' => $status]);
            return (int) $stmt->fetchColumn();
        }
        return (int) $this->db->query("SELECT COUNT(*) FROM resenhas")->fetchColumn();
    }
}

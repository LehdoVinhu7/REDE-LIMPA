<?php

namespace App\Models;

use App\Core\Model;
use PDOException;

/**
 * Model de avaliações - responsável: Heverton Nunes.
 * tipo_voto: 'util' ou 'nao_util'. Cada usuário vota uma vez por notícia.
 */
class Avaliacao extends Model
{
    /** Registra o voto. Retorna false se o usuário já avaliou esta notícia. */
    public function votar(int $idUsuario, int $idNoticia, string $tipoVoto, ?string $ip): bool
    {
        $sql = "INSERT INTO avaliacoes (id_usuario, id_noticia, tipo_voto, ip_origem)
                VALUES (:usuario, :noticia, :tipo, :ip)";
        try {
            $this->db->prepare($sql)->execute([
                'usuario' => $idUsuario, 'noticia' => $idNoticia, 'tipo' => $tipoVoto, 'ip' => $ip,
            ]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // violação do UNIQUE (voto duplicado)
                return false;
            }
            throw $e;
        }
    }

    /** Voto do usuário na notícia ('util', 'nao_util') ou null se ainda não votou. */
    public function votoDoUsuario(int $idUsuario, int $idNoticia): ?string
    {
        $stmt = $this->db->prepare(
            "SELECT tipo_voto FROM avaliacoes WHERE id_usuario = :usuario AND id_noticia = :noticia"
        );
        $stmt->execute(['usuario' => $idUsuario, 'noticia' => $idNoticia]);
        $voto = $stmt->fetchColumn();
        return $voto === false ? null : $voto;
    }

    /** Totais de votos de uma notícia: ['util' => n, 'nao_util' => n]. */
    public function totais(int $idNoticia): array
    {
        $stmt = $this->db->prepare(
            "SELECT tipo_voto, COUNT(*) AS total FROM avaliacoes WHERE id_noticia = :id GROUP BY tipo_voto"
        );
        $stmt->execute(['id' => $idNoticia]);

        $totais = ['util' => 0, 'nao_util' => 0];
        foreach ($stmt->fetchAll() as $linha) {
            $totais[$linha['tipo_voto']] = (int) $linha['total'];
        }
        return $totais;
    }

    /** Lista completa para o painel administrativo. */
    public function listarTodas(): array
    {
        $sql = "SELECT a.id_avaliacao, a.tipo_voto, a.ip_origem, a.data_voto,
                       u.nome AS usuario, n.id_noticia, n.titulo
                FROM avaliacoes a
                JOIN usuarios u ON u.id_usuario = a.id_usuario
                JOIN noticias n ON n.id_noticia = a.id_noticia
                ORDER BY a.data_voto DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /** Resumo por notícia: total de votos úteis e não úteis. */
    public function resumoPorNoticia(): array
    {
        $sql = "SELECT n.id_noticia, n.titulo,
                       SUM(a.tipo_voto = 'util')     AS util,
                       SUM(a.tipo_voto = 'nao_util') AS nao_util
                FROM avaliacoes a
                JOIN noticias n ON n.id_noticia = a.id_noticia
                GROUP BY n.id_noticia, n.titulo
                ORDER BY COUNT(*) DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM avaliacoes")->fetchColumn();
    }
}

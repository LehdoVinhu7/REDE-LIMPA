# Kaio César: resenhas, moderação e páginas informativas

**Tabela:** `resenhas` (FKs: `id_usuario`, `id_noticia`)

## O que esta parte entrega
- **Resenhas:** usuários logados enviam resenhas nas notícias; elas ficam **Pendentes** até a moderação.
- **Minhas resenhas:** o usuário acompanha o status (Pendente, Aprovado, Rejeitado) de cada uma.
- **Moderação (admin):** filtrar por status, aprovar, rejeitar e excluir.
- **Páginas informativas:** cidadania digital, crimes cibernéticos, **canais oficiais de denúncia** (com links) e contato.

## Arquivos
| Pasta | Arquivos |
|---|---|
| `app/models/` | `Resenha` |
| `app/controllers/` | `ResenhaController`, `PaginaController` |
| `app/validators/` | `ResenhaValidator` |
| `app/views/resenhas/` | `minhas`, `moderar` |
| `app/views/paginas/` | `cidadania`, `crimes`, `denuncia`, `contato` |
| `config/` | `canais.php` (lista dos canais de denúncia) |

## Dependências
Precisa da base do **Lemuel** (roteador, layouts, `Auth`, `Csrf`) e da tabela `noticias`. O formulário e a lista de resenhas aparecem em `noticias/ver.php` (Samuel), alimentados pelo seu Model.

## Fluxos que você precisa saber explicar
1. **Ciclo de vida:** a resenha nasce `Pendente` (padrão da coluna no banco). Só quando o admin aprova ela aparece para o público (`listarAprovadasPorNoticia` filtra por `'Aprovado'`).
2. **Quem pode o quê:** enviar exige login e notícia publicada; aprovar, rejeitar e excluir exigem admin, POST e token CSRF.
3. **Validação:** de 10 a 1000 caracteres, no `ResenhaValidator`. O texto é escapado com `e()` ao exibir (XSS).
4. **Minhas resenhas:** `listarPorUsuario` filtra pelo `id_usuario` da sessão, então ninguém vê as resenhas dos outros.
5. **Canais de denúncia:** ficam em `config/canais.php` (array) e alimentam a home e a página `denuncia`. Não há tabela porque o modelo do grupo tem 5 tabelas.
6. **Contato:** o formulário abre o programa de e-mail do visitante (nada é salvo). **Troque o e-mail** em `views/paginas/contato.php` e **confira os links** dos canais antes da apresentação.

## Como testar a sua parte
Enviar resenha curta (deve recusar) · enviar resenha válida e conferir que **não** aparece na notícia · ver o status em `/resenha/minhas` · aprovar como admin e conferir que apareceu · rejeitar e conferir que sumiu · excluir · abrir as 4 páginas informativas.

## Commits sugeridos
`feat: adiciona model de resenhas` · `feat: implementa envio de resenhas` · `feat: adiciona página minhas resenhas` · `feat: implementa moderação de resenhas` · `feat: adiciona páginas de cidadania digital e crimes cibernéticos` · `feat: adiciona página de canais de denúncia` · `feat: adiciona página de contato`

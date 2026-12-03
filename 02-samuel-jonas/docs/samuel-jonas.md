# Samuel Jonas: notícias

**Tabela:** `noticias` (FKs: `id_usuario`, `id_categoria`)

## O que esta parte entrega
- **Área pública:** página inicial, listagem de notícias em cards (título, imagem, categoria e resumo), filtro por categoria, **pesquisa** por título e texto, página individual da notícia.
- **Área administrativa:** CRUD completo de notícias (cadastrar, listar, editar, excluir), com status Rascunho/Publicado e **upload de imagem de capa**.

## Arquivos
| Pasta | Arquivos |
|---|---|
| `app/models/` | `Noticia` |
| `app/controllers/` | `NoticiaController`, `HomeController` |
| `app/validators/` | `NoticiaValidator` |
| `app/views/noticias/` | `index`, `ver`, `admin`, `form`, `_card` |
| `app/views/home/` | `index` |

## Dependências
Precisa da base do **Lemuel** (roteador, layouts, `Auth`, `Csrf`, tabela `categorias`). A página `noticias/ver.php` também exibe os blocos de avaliação (Heverton) e de resenhas (Kaio), que são alimentados pelos Models deles.

## Fluxos que você precisa saber explicar
1. **Listagem com JOIN:** `Noticia::listarPublicadas` junta `noticias`, `categorias` e `usuarios` para trazer categoria e autor na mesma consulta; os filtros (categoria, texto) são montados com parâmetros nomeados.
2. **Pesquisa:** usa `LIKE` com `addcslashes` para que `%` e `_` digitados pelo usuário sejam tratados como texto.
3. **Rascunho x Publicado:** visitantes só veem notícias publicadas; admin vê rascunhos. Ao publicar um rascunho, `data_publicacao` é atualizada no `UPDATE`.
4. **Upload seguro:** o `NoticiaValidator` confere o tipo real do arquivo (`finfo`) e o tamanho; o Controller salva com nome aleatório em `public/img/uploads`.
5. **XSS:** todo texto é impresso com `e()` (`htmlspecialchars`); o corpo da notícia usa `white-space: pre-line` para manter os parágrafos.
6. **Exclusão:** só por POST com token CSRF; remove também o arquivo da capa e as avaliações/resenhas (CASCADE).

## Como testar a sua parte
Criar notícia com título curto (deve acusar erro) · enviar arquivo que não é imagem · enviar imagem válida · salvar como Rascunho e conferir que o visitante não a vê (404) · publicar · editar e trocar/remover a capa · pesquisar uma palavra · filtrar por categoria · excluir.

## Commits sugeridos
`feat: adiciona model de notícias` · `feat: adiciona listagem pública de notícias` · `feat: adiciona página individual da notícia` · `feat: implementa cadastro de notícias com upload de capa` · `feat: implementa edição de notícias` · `feat: implementa exclusão de notícias` · `feat: adiciona pesquisa e filtro por categoria` · `feat: monta a página inicial`

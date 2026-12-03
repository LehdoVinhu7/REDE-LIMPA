# Heverton Nunes: avaliações e painel administrativo

**Tabela:** `avaliacoes` (FKs: `id_usuario`, `id_noticia`)

## O que esta parte entrega
- **Avaliação de notícias** (útil / não útil) por usuários logados, com **um voto por usuário em cada notícia** e registro do IP de origem.
- **Admin:** visualização das avaliações (resumo por notícia e lista completa).
- **Painel administrativo** com cards de indicadores (notícias, rascunhos, categorias, usuários, avaliações, resenhas pendentes) e atalhos.

## Arquivos
| Pasta | Arquivos |
|---|---|
| `app/models/` | `Avaliacao` |
| `app/controllers/` | `AvaliacaoController`, `AdminController` |
| `app/validators/` | `AvaliacaoValidator` |
| `app/views/avaliacoes/` | `admin` |
| `app/views/admin/` | `index` |

## Dependências
Precisa da base do **Lemuel** (roteador, layouts, `Auth`, `Csrf`). O painel usa os Models de todos para contar registros (`Noticia`, `Categoria`, `Usuario`, `Resenha`).

## Fluxos que você precisa saber explicar
1. **Voto único:** o banco tem `UNIQUE (id_usuario, id_noticia)`. O `Avaliacao::votar` tenta o `INSERT` e, se o MySQL devolver o erro `23000` (violação do UNIQUE), retorna `false` e o Controller avisa que a pessoa já votou. A regra fica no banco e não depende só do PHP.
2. **Segurança do voto:** só aceita POST, exige login, confere o token CSRF, valida o tipo (`util` ou `nao_util`) e só aceita notícia publicada.
3. **IP de origem:** vem de `$_SERVER['REMOTE_ADDR']` (IP da conexão), não de cabeçalhos que o usuário poderia forjar.
4. **Totais:** `GROUP BY tipo_voto` para contar votos; `SUM(tipo_voto = 'util')` no resumo do admin.
5. **Painel:** cada indicador vem de um `COUNT(*)` nos Models; o admin é verificado em `exigirAdmin()` no Controller.

## Como testar a sua parte
Votar sem estar logado (deve pedir login) · votar como usuário · tentar votar de novo (deve avisar) · conferir os totais na notícia · abrir `/avaliacao/admin` como admin · abrir `/admin` e conferir os números · acessar `/admin` como usuário comum (403).

## Commits sugeridos
`feat: adiciona model de avaliações` · `feat: implementa voto em notícias` · `fix: impede voto duplicado` · `feat: exibe totais de avaliações na notícia` · `feat: adiciona tela de avaliações no admin` · `feat: adiciona painel administrativo com indicadores`

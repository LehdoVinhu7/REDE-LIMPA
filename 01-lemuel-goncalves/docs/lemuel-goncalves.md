# Lemuel Gonçalves: base do sistema, usuários e categorias

**Tabelas:** `usuarios`, `categorias` (sem chaves estrangeiras)

## O que esta parte entrega
- **Base do projeto** usada por todos: conexão PDO, roteador (URL `/controller/método/parâmetros`), Controller e Model base, sessão (`Auth`), proteção CSRF, mensagens flash, funções auxiliares, layouts (público e administrativo), CSS e JS.
- **Usuários:** cadastro, login, logout, gerenciamento (listar, alterar nível de acesso, excluir) com regras de proteção (admin não altera nem exclui a si mesmo; autor de notícias não pode ser excluído).
- **Categorias:** CRUD completo (admin), com `slug` automático e opção de ativar/desativar.
- **Banco de dados:** `database/database.sql` (5 tabelas, restrições, dados de exemplo).

## Arquivos
| Pasta | Arquivos |
|---|---|
| `config/` | `Database.php`, `config.php` |
| `public/` | `index.php`, `.htaccess`, `css/style.css`, `js/main.js`, `img/uploads/.gitkeep` |
| `app/core/` | `Router`, `Controller`, `Model`, `Auth`, `Csrf`, `Flash`, `helpers` |
| `app/models/` | `Usuario`, `Categoria` |
| `app/controllers/` | `UsuarioController`, `CategoriaController`, `ErroController` |
| `app/validators/` | `UsuarioValidator`, `CategoriaValidator` |
| `app/views/` | `layouts/` (4 arquivos), `erros/`, `usuarios/`, `categorias/` |
| raiz | `.htaccess`, `.gitignore`, `README.md`, `database/database.sql` |

## Fluxos que você precisa saber explicar
1. **Como a URL vira código:** `public/index.php` carrega o autoload e chama `Router::executar()`, que lê `/noticias/ver/3`, escolhe `NoticiaController`, confere se o método é público e chama `ver(3)`.
2. **Login:** o `UsuarioController::login` valida, busca o usuário pelo e-mail, confere com `password_verify`, chama `Auth::entrar` (que faz `session_regenerate_id`) e redireciona. A mensagem de erro é a mesma para e-mail inexistente e senha errada.
3. **Cadastro:** valida (nome, e-mail, senha de 8+ caracteres e confirmação), checa e-mail repetido e grava com `password_hash`.
4. **CSRF:** `csrf_field()` coloca o token no formulário e `verificarCsrf()` confere no Controller.
5. **Por que `ON DELETE RESTRICT` em notícias** e `CASCADE` em avaliações/resenhas.
6. **Por que a Database usa `ATTR_EMULATE_PREPARES => false`** e modo de erro por exceção.

## Como testar a sua parte
Cadastrar com senha curta, e-mail inválido e e-mail repetido · login errado e certo · acessar `/admin` como usuário comum (deve dar 403) · criar, editar, desativar e excluir categoria · tentar excluir categoria com notícias (deve avisar) · promover um usuário a admin · tentar excluir a própria conta.

## Commits sugeridos (faça-os conforme for implementando)
`feat: adiciona script SQL do banco` · `feat: adiciona conexão PDO` · `feat: adiciona roteador e ponto de entrada` · `feat: adiciona layouts e identidade visual` · `feat: implementa cadastro e login` · `feat: implementa CRUD de categorias` · `feat: implementa gerenciamento de usuários`

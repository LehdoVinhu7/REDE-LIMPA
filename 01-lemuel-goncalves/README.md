# REDELIMPA.COM

Plataforma web informativa sobre **cidadania digital, crimes cibernéticos e segurança na internet**.
Reúne conteúdo educativo, orientações de prevenção e acesso rápido aos **canais oficiais de denúncia**.

Projeto Interdisciplinar (PHP, POO, MVC, MySQL e Bootstrap) - IFBaiano Campus Guanambi,
Curso Técnico em Informática para Internet. Professor: Cleiton de Miranda Brito.

## Equipe e responsabilidades

| Integrante | Tabela(s) | Arquivos principais |
|---|---|---|
| **Lemuel Gonçalves** | `usuarios`, `categorias` | `Usuario`, `Categoria` (models) · `UsuarioController`, `CategoriaController` · `UsuarioValidator`, `CategoriaValidator` · `views/usuarios`, `views/categorias` · base do sistema (`config/`, `app/core/`, `public/index.php`, layouts) |
| **Samuel Jonas** | `noticias` | `Noticia` · `NoticiaController`, `HomeController` · `NoticiaValidator` · `views/noticias`, `views/home` |
| **Heverton Nunes** | `avaliacoes` | `Avaliacao` · `AvaliacaoController`, `AdminController` · `AvaliacaoValidator` · `views/avaliacoes`, `views/admin` |
| **Kaio César** | `resenhas` | `Resenha` · `ResenhaController`, `PaginaController` · `ResenhaValidator` · `views/resenhas`, `views/paginas` |

Cada Model, Controller e Validator traz o responsável no comentário do topo do arquivo.
O **registro de tarefas** de cada integrante está em `docs/` (`lemuel-goncalves.md`, `samuel-jonas.md`, `heverton-nunes.md`, `kaio-cesar.md`),
e o passo a passo para subir no GitHub está em `docs/como-subir-no-github.md`.

## Requisitos

- PHP 8.0 ou superior, com as extensões `pdo_mysql`, `mbstring` e `fileinfo` (todas vêm ativas no XAMPP)
- MySQL 8 / MariaDB 10.4 ou superior
- Internet no navegador (Bootstrap 5, Bootstrap Icons e a fonte Sora são carregados por CDN)

## Instalação

1. **Banco de dados.** Importe `database/database.sql` (phpMyAdmin > Importar, ou `mysql -u root -p < database/database.sql`).
   O script cria o banco `redelimpa`, as 5 tabelas, 5 categorias, 2 contas e 5 notícias de exemplo.
2. **Configuração.** Abra `config/config.php` e ajuste host, banco, usuário e senha do seu MySQL
   (no XAMPP o padrão `root` sem senha já funciona).
3. **Executar** - escolha uma opção:
   - **Servidor do PHP** (mais simples), na pasta do projeto:
     `php -S localhost:8000 -t public public/index.php` e abra <http://localhost:8000>
   - **XAMPP/Apache:** coloque a pasta em `htdocs/redelimpa`, ative o `mod_rewrite` e abra
     <http://localhost/redelimpa/>. Os `.htaccess` da raiz e de `public/` fazem o roteamento e
     impedem o acesso direto a `app/`, `config/` e `database/`.

### Contas de teste (troque as senhas antes de publicar)

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | admin@redelimpa.com | `Admin@123` |
| Usuário | usuario@redelimpa.com | `Usuario@123` |

## Arquitetura

```
app/
  controllers/   Controllers (um por recurso)
  models/        Models (PDO + prepared statements)
  validators/    Validação dos formulários
  views/         layouts/ home/ noticias/ categorias/ usuarios/ avaliacoes/ resenhas/ admin/ paginas/ erros/
  core/          Router, Controller e Model base, Auth, Csrf, Flash, helpers
config/          Database.php (conexão PDO), config.php, canais.php (canais de denúncia)
public/          index.php (ponto de entrada único), css/, js/, img/uploads/
database/        database.sql
```

- **Model:** acesso ao banco, sem HTML. **View:** só apresentação, sem SQL. **Controller:** recebe a requisição, valida e escolhe a View.
- Uma classe por arquivo; namespaces espelham as pastas (`App\Models`, `App\Controllers`, `App\Validators`, `App\Core`, `Config`).
- URLs no formato `/controller/método/parâmetros`, por exemplo `/noticias/ver/3`.
- Herança usada onde faz sentido: todos os Controllers estendem `Core\Controller` e todos os Models estendem `Core\Model`.

### Rotas principais

| Área | URL |
|---|---|
| Pública | `/`, `/noticias`, `/noticias/categoria/{slug}`, `/noticias/ver/{id}`, `/noticias?q=texto`, `/pagina/cidadania`, `/pagina/crimes`, `/pagina/denuncia`, `/pagina/contato` |
| Usuário | `/usuario/cadastro`, `/usuario/login`, `/usuario/logout` (POST), `/avaliacao/votar` (POST), `/resenha/enviar` (POST), `/resenha/minhas` |
| Admin | `/admin`, `/noticias/admin`, `/noticias/criar`, `/noticias/editar/{id}`, `/categorias`, `/usuario/admin`, `/avaliacao/admin`, `/resenha/moderar` |

## Ajustes feitos no modelo de banco (a confirmar com o grupo)

As 5 tabelas e os relacionamentos do diagrama foram mantidos. Foram feitas estas mudanças:

1. `categorias.categorias` (TEXT NOT NULL) repetia `nome_categoria`; virou **`descricao`** (opcional).
2. `resenhas.status_moderacao` tinha padrão `'Aprovado'`, o que anulava a moderação; agora o padrão é **`'Pendente'`**.
3. `avaliacoes` ganhou **`UNIQUE (id_usuario, id_noticia)`**: um voto por usuário em cada notícia.
4. Valores permitidos definidos com `CHECK`: `nivel_acesso` (`usuario`/`admin`), `status` da notícia (`Rascunho`/`Publicado`), `tipo_voto` (`util`/`nao_util`) e `status_moderacao` (`Pendente`/`Aprovado`/`Rejeitado`).
5. Datas com `DEFAULT CURRENT_TIMESTAMP`; correção do "DEFAUT" do diagrama.
6. Chaves estrangeiras: `noticias` usa `ON DELETE RESTRICT` (não apaga autor/categoria com notícias); `avaliacoes` e `resenhas` usam `CASCADE`.

## Segurança

Senhas com `password_hash`/`password_verify` · sessões com `session_regenerate_id` no login · cookie `HttpOnly` + `SameSite=Lax` ·
PDO com prepared statements reais · saída escapada com `htmlspecialchars` (XSS) · token CSRF em todo POST ·
ações destrutivas só por POST · permissões verificadas no Controller (não só escondidas na View) ·
upload de capa validado por tipo real (finfo), tamanho (2 MB) e nome aleatório.

## Decisões e limitações conhecidas

- **Canais de denúncia e contato não têm tabela.** O Projeto Integrador cita `CanalDenuncia` e `MensagemContato`, mas o modelo tem 5 tabelas. Os canais ficam em `config/canais.php`
  e o formulário de contato abre o e-mail do visitante (nada é salvo). Se o grupo quiser persistir, será preciso propor e justificar novas tabelas ao professor.
  **Troque o e-mail em `views/paginas/contato.php`** e confira os links dos canais antes da apresentação.
- Categoria **inativa** some dos filtros públicos e dos formulários, mas suas notícias continuam publicadas.
- Sem paginação nas listagens, sem recuperação de senha e sem limite de tentativas de login.
- Os textos das páginas informativas e as notícias de exemplo são originais do projeto e devem ser revisados pelo grupo.

## Testes realizados

Executados com PHP 8.3 + MariaDB 10.11, via servidor embutido e via Apache (subpasta, com `.htaccess`), usando `curl`:
cadastro e validações · login/logout · permissões (visitante, usuário e admin) em todas as rotas administrativas · CRUD de notícias com upload
(imagem válida, arquivo falso e arquivo > 2 MB) · CRUD de categorias · voto único por notícia · envio, moderação e exibição de resenhas ·
gerenciamento de usuários · pesquisa e filtro por categoria · integridade do banco (UNIQUE, FK, CHECK, CASCADE) · CSRF · XSS · SQL injection · 27 telas sem avisos do PHP.

**Não testados:** aparência e responsividade em navegador/celular (o ambiente de teste não carrega os CDNs), XAMPP no Windows e MySQL 5.7.
**Façam esses testes manualmente** (Chrome/Firefox, DevTools em modo celular) antes de apresentar.

## Git (exigência da disciplina)

Cada integrante deve trabalhar em uma branch própria (`feat/noticias`, `feat/avaliacoes`...) e versionar sua parte com commits claros
(`feat: adiciona edição de notícias`). Mantenha o `.gitignore` do projeto.

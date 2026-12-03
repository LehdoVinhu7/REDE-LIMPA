# Como subir o REDELIMPA.COM no GitHub (4 integrantes)

O projeto veio dividido em **4 pastas**, uma por integrante. Cada pasta já traz os arquivos no caminho certo (`app/...`, `config/...`, `public/...`),
então **o conteúdo das 4 pastas, juntado na raiz de um mesmo repositório, forma o sistema completo**.

| Pasta | Integrante | Parte |
|---|---|---|
| `01-lemuel-goncalves` | Lemuel Gonçalves | base do sistema, usuários, categorias e banco de dados |
| `02-samuel-jonas` | Samuel Jonas | notícias e página inicial |
| `03-heverton-nunes` | Heverton Nunes | avaliações e painel administrativo |
| `04-kaio-cesar` | Kaio César | resenhas, moderação e páginas informativas |

> **Importante:** uma pasta sozinha não executa. As partes dependem umas das outras (por exemplo, todas usam o roteador e os layouts do Lemuel).
> Para ver o sistema funcionando, junte as 4 em uma pasta só, como no passo 5.

## Passo a passo

### 0. Antes de tudo (cada um, uma vez)
Configure o Git com o **mesmo e-mail da sua conta do GitHub**, para os commits aparecerem com o seu nome:
```
git config --global user.name "Seu Nome"
git config --global user.email "seu-email-do-github@exemplo.com"
```

### 1. Lemuel cria o repositório (primeiro, porque todos dependem da base)
1. No GitHub: **New repository** > nome `redelimpa` > Create.
2. Em **Settings > Collaborators**, adicione Samuel, Heverton e Kaio.
3. No computador: `git clone https://github.com/USUARIO/redelimpa.git`
4. **Copie o CONTEÚDO** da pasta `01-lemuel-goncalves` para dentro da pasta `redelimpa` clonada
   (entre na pasta, selecione tudo, inclusive arquivos ocultos como `.htaccess` e `.gitignore`, e cole; não cole a pasta em si).
5. Faça os commits e envie:
```
git add .
git commit -m "feat: adiciona base do sistema, usuários e categorias"
git push origin main
```

### 2. Samuel, Heverton e Kaio (depois que o Lemuel subir a base)
```
git clone https://github.com/USUARIO/redelimpa.git
cd redelimpa
git checkout -b feat/noticias        # Samuel
git checkout -b feat/avaliacoes      # Heverton
git checkout -b feat/resenhas        # Kaio   (cada um cria só a sua branch)
```
Copie o **conteúdo** da sua pasta para dentro de `redelimpa`, depois:
```
git add .
git commit -m "feat: adiciona notícias"     # mensagem clara sobre a sua parte
git push origin feat/noticias               # nome da sua branch
```
No GitHub, abra um **Pull Request** da sua branch para `main`; o grupo revisa e faz o **merge**.
Depois: `git checkout main` e `git pull`.

### 3. Faça commits de verdade, ao longo do tempo
A disciplina avalia o **histórico do Git**: commits progressivos, mensagens claras e participação de todos. Em vez de um commit único com tudo:
- envie arquivo por arquivo ou funcionalidade por funcionalidade, em commits separados (há sugestões de mensagens no arquivo `docs/` de cada integrante);
- leia, rode e entenda o seu código antes de subir; o professor pode pedir que você explique ou altere um trecho na defesa.

### 4. Configure e rode (cada um, na sua máquina, depois do `git pull`)
1. Importe `database/database.sql` no MySQL (phpMyAdmin > Importar).
2. Ajuste `config/config.php` com usuário e senha do seu MySQL (no XAMPP o padrão já funciona).
3. Na pasta do projeto: `php -S localhost:8000 -t public public/index.php` e abra <http://localhost:8000>
   (ou coloque a pasta em `htdocs` do XAMPP e abra `http://localhost/redelimpa/`).
4. Conta de teste do admin: `admin@redelimpa.com` / `Admin@123`.

### 5. Testar tudo junto sem GitHub (opcional)
Crie uma pasta vazia, copie para dentro dela o conteúdo das 4 pastas (se o sistema perguntar sobre substituir arquivos, não deve haver conflitos,
pois cada arquivo pertence a uma só pessoa) e siga o passo 4.

## Antes da apresentação
- Troque o e-mail de contato em `app/views/paginas/contato.php` e confira os links dos canais em `config/canais.php`.
- Troque as senhas das contas de teste.
- Teste no navegador e no celular (modo responsivo do DevTools).
- O material da disciplina traz a orientação "não crie o código completo": combine com o professor como o uso de ferramentas de IA será considerado.

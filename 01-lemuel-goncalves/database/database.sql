-- =====================================================================
-- REDELIMPA.COM - Script de criação do banco de dados
-- IFBaiano Campus Guanambi - Projeto Interdisciplinar (MVC)
--
-- Tabelas e responsáveis:
--   usuarios, categorias ... Lemuel Gonçalves
--   noticias ............... Samuel Jonas
--   avaliacoes ............. Heverton Nunes
--   resenhas ............... Kaio César
--
-- Ajustes em relação ao diagrama original (justificados no README):
--   * categorias.categorias (redundante) virou "descricao" (opcional)
--   * resenhas.status_moderacao agora começa como 'Pendente'
--   * avaliacoes ganhou UNIQUE (id_usuario, id_noticia)
--   * datas com DEFAULT CURRENT_TIMESTAMP e valores permitidos com CHECK
-- =====================================================================

CREATE DATABASE IF NOT EXISTS redelimpa
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE redelimpa;

-- Ordem inversa de criação, por causa das chaves estrangeiras
DROP TABLE IF EXISTS resenhas;
DROP TABLE IF EXISTS avaliacoes;
DROP TABLE IF EXISTS noticias;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;

-- ---------------------------------------------------------------------
-- usuarios (Lemuel)
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario    INT          NOT NULL AUTO_INCREMENT,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    senha_hash    VARCHAR(255) NOT NULL,
    nivel_acesso  VARCHAR(20)  NOT NULL DEFAULT 'usuario',
    data_cadastro DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_usuarios_email (email),
    CONSTRAINT ck_usuarios_nivel CHECK (nivel_acesso IN ('usuario', 'admin'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- categorias (Lemuel)
-- ---------------------------------------------------------------------
CREATE TABLE categorias (
    id_categoria   INT          NOT NULL AUTO_INCREMENT,
    nome_categoria VARCHAR(50)  NOT NULL,
    descricao      TEXT         NULL,
    slug           VARCHAR(60)  NOT NULL,
    ativo          TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id_categoria),
    UNIQUE KEY uq_categorias_nome (nome_categoria),
    UNIQUE KEY uq_categorias_slug (slug)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- noticias (Samuel)
-- RESTRICT: não deixa apagar autor ou categoria que ainda têm notícias
-- ---------------------------------------------------------------------
CREATE TABLE noticias (
    id_noticia      INT          NOT NULL AUTO_INCREMENT,
    id_usuario      INT          NOT NULL,
    id_categoria    INT          NOT NULL,
    titulo          VARCHAR(200) NOT NULL,
    corpo_texto     TEXT         NOT NULL,
    imagem_capa     VARCHAR(255) NULL,
    status          VARCHAR(20)  NOT NULL DEFAULT 'Rascunho',
    data_publicacao DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_noticia),
    CONSTRAINT fk_noticias_usuario   FOREIGN KEY (id_usuario)
        REFERENCES usuarios (id_usuario)     ON DELETE RESTRICT,
    CONSTRAINT fk_noticias_categoria FOREIGN KEY (id_categoria)
        REFERENCES categorias (id_categoria) ON DELETE RESTRICT,
    CONSTRAINT ck_noticias_status CHECK (status IN ('Rascunho', 'Publicado'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- avaliacoes (Heverton)
-- UNIQUE: um usuário só avalia uma vez cada notícia
-- ---------------------------------------------------------------------
CREATE TABLE avaliacoes (
    id_avaliacao INT         NOT NULL AUTO_INCREMENT,
    id_usuario   INT         NOT NULL,
    id_noticia   INT         NOT NULL,
    tipo_voto    VARCHAR(10) NOT NULL,
    ip_origem    VARCHAR(45) NULL,
    data_voto    DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_avaliacao),
    UNIQUE KEY uq_avaliacao_usuario_noticia (id_usuario, id_noticia),
    CONSTRAINT fk_avaliacoes_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios (id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_avaliacoes_noticia FOREIGN KEY (id_noticia)
        REFERENCES noticias (id_noticia) ON DELETE CASCADE,
    CONSTRAINT ck_avaliacoes_voto CHECK (tipo_voto IN ('util', 'nao_util'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- resenhas (Kaio)
-- Toda resenha nasce 'Pendente' e só aparece depois de aprovada
-- ---------------------------------------------------------------------
CREATE TABLE resenhas (
    id_resenha       INT         NOT NULL AUTO_INCREMENT,
    id_usuario       INT         NOT NULL,
    id_noticia       INT         NOT NULL,
    texto_resenha    TEXT        NOT NULL,
    status_moderacao VARCHAR(20) NOT NULL DEFAULT 'Pendente',
    data_envio       DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_resenha),
    CONSTRAINT fk_resenhas_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios (id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_resenhas_noticia FOREIGN KEY (id_noticia)
        REFERENCES noticias (id_noticia) ON DELETE CASCADE,
    CONSTRAINT ck_resenhas_status CHECK (status_moderacao IN ('Pendente', 'Aprovado', 'Rejeitado'))
) ENGINE=InnoDB;

-- =====================================================================
-- DADOS INICIAIS
-- =====================================================================

-- Contas de teste (troque as senhas antes de publicar o sistema):
--   admin@redelimpa.com    senha: Admin@123
--   usuario@redelimpa.com  senha: Usuario@123
INSERT INTO usuarios (nome, email, senha_hash, nivel_acesso) VALUES
('Administrador', 'admin@redelimpa.com',   '$2y$10$zv1iOCQh.OMTKAMLUNdXbu2J8vK.cBKABn4INEb/Lq/0/OPJhcpPe', 'admin'),
('Usuário Teste', 'usuario@redelimpa.com', '$2y$10$DToSBop2TQec9.hv.TZpWeH0726XEsMojwAdmNpbNPh6aJWLj3nla',  'usuario');

INSERT INTO categorias (nome_categoria, descricao, slug) VALUES
('Golpes e fraudes',   'Phishing, falsos perfis, golpes do PIX e outras fraudes eletrônicas.', 'golpes-e-fraudes'),
('Cyberbullying',      'Ofensas, ameaças e perseguição no ambiente virtual.',                  'cyberbullying'),
('Privacidade e LGPD', 'Proteção de dados pessoais e direitos do titular.',                    'privacidade-e-lgpd'),
('Segurança de contas','Senhas, verificação em duas etapas e invasão de contas.',              'seguranca-de-contas'),
('Como denunciar',     'Passo a passo e canais oficiais para registrar ocorrências.',          'como-denunciar');

INSERT INTO noticias (id_usuario, id_categoria, titulo, corpo_texto, status) VALUES
(1, 1, 'Como reconhecer um golpe de phishing',
'Phishing é a tentativa de enganar a vítima para que ela entregue senhas, códigos ou dados bancários. A mensagem costuma imitar um banco, uma loja ou um órgão público e traz um link ou anexo.

Desconfie de mensagens que criam urgência (“sua conta será bloqueada hoje”), de erros de escrita e de endereços de site parecidos com o original. Antes de clicar, passe o cursor sobre o link para ver o endereço verdadeiro.

Bancos não pedem senha completa nem códigos de confirmação por telefone, e-mail ou aplicativo de mensagens. Na dúvida, entre em contato pelo canal oficial da instituição, digitando o endereço você mesmo.', 'Publicado'),
(1, 4, 'Verificação em duas etapas: a proteção que faltava na sua conta',
'Senhas vazam, e muita gente repete a mesma senha em vários serviços. A verificação em duas etapas acrescenta uma segunda barreira: mesmo que alguém descubra sua senha, ainda precisa do segundo fator.

Prefira aplicativos autenticadores ou chaves de segurança. Códigos por SMS são melhores que nada, mas podem ser interceptados em alguns golpes.

Ative o recurso primeiro no e-mail principal, nas redes sociais e no aplicativo do banco. Guarde os códigos de recuperação em local seguro e nunca compartilhe códigos recebidos com ninguém.', 'Publicado'),
(1, 5, 'O que fazer depois de cair em um golpe online',
'Agir rápido aumenta as chances de reduzir o prejuízo. Comece avisando o banco ou a plataforma envolvida, para bloquear contas, cartões ou transferências.

Preserve as provas: tire capturas de tela das conversas, anote links, nomes de perfil, valores, datas e horários, e guarde comprovantes. Não apague as mensagens.

Em seguida, registre a ocorrência na Delegacia Virtual ou em uma delegacia e, se o caso envolver violação de direitos humanos, use a denúncia da SaferNet Brasil. Denunciar ajuda a identificar criminosos e a produzir estatísticas reais sobre esses crimes.', 'Publicado'),
(1, 2, 'Cyberbullying: como apoiar quem sofre e o que fazer',
'Cyberbullying é a perseguição, humilhação ou ameaça repetida por meio de redes sociais, jogos ou aplicativos de mensagens. Os efeitos emocionais podem ser graves, e a exposição tende a se espalhar rápido.

Quem é vítima deve guardar as provas, bloquear o agressor, denunciar o perfil na própria plataforma e conversar com alguém de confiança. Responsáveis e escolas precisam ser acionados quando envolver crianças e adolescentes.

Quem presencia também tem papel importante: não compartilhe o conteúdo ofensivo, apoie a vítima e denuncie.', 'Publicado'),
(1, 3, 'LGPD no dia a dia: seus dados também são seus direitos',
'A Lei Geral de Proteção de Dados (Lei nº 13.709/2018) garante que você saiba como seus dados pessoais são coletados e usados por empresas e órgãos públicos.

Entre os direitos do titular estão confirmar se há tratamento de dados, acessar e corrigir informações e pedir a eliminação quando cabível. Leia a política de privacidade e forneça apenas o necessário.

Em caso de vazamento ou uso indevido, procure primeiro o canal do controlador dos dados e, se não houver solução, a Autoridade Nacional de Proteção de Dados (ANPD).', 'Rascunho');

-- Uma avaliação e uma resenha de exemplo
INSERT INTO avaliacoes (id_usuario, id_noticia, tipo_voto, ip_origem) VALUES (2, 1, 'util', '127.0.0.1');
INSERT INTO resenhas (id_usuario, id_noticia, texto_resenha, status_moderacao) VALUES
(2, 1, 'Conteúdo bem direto. Já recebi mensagens assim e quase cliquei no link.', 'Aprovado');

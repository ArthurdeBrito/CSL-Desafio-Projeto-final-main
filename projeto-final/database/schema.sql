-- =============================================
-- ESPORTS NEWS PORTAL - Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS projetofinalesporte
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE projetofinalesporte;

-- =============================================
-- Tabela de Usuários
-- =============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    avatar_url VARCHAR(500) DEFAULT NULL,
    tipo ENUM('admin', 'editor', 'usuario') DEFAULT 'usuario',
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- Tabela de Categorias
-- =============================================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    icone VARCHAR(50) DEFAULT 'gamepad',
    cor VARCHAR(7) DEFAULT '#DC2626',
    descricao TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- Tabela de Notícias
-- =============================================
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    resumo TEXT,
    conteudo LONGTEXT NOT NULL,
    imagem_url VARCHAR(500) DEFAULT NULL,
    categoria_id INT,
    autor_id INT,
    destaque BOOLEAN DEFAULT FALSE,
    status ENUM('publicado', 'rascunho') DEFAULT 'rascunho',
    visualizacoes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- Dados Iniciais - Admin padrão (senha: admin123)
-- =============================================
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador', 'admin@esportsnews.com', '$2y$10$Hw6F8H0fDOj1VJql8qezM.Cynkz5l80ONXKE0vy374ZE6hlyQR8PG', 'admin');

-- =============================================
-- Categorias Iniciais
-- =============================================
INSERT INTO categorias (nome, slug, icone, cor, descricao) VALUES
('League of Legends', 'league-of-legends', 'trophy', '#C89B3C', 'Notícias sobre LoL, campeonatos e times'),
('CS2', 'cs2', 'crosshairs', '#DE9B35', 'Counter-Strike 2 - competições e updates'),
('Valorant', 'valorant', 'bullseye', '#FF4655', 'Valorant Champions Tour e novidades'),
('Free Fire', 'free-fire', 'fire', '#FF5722', 'Free Fire - campeonatos e atualizações'),
('Fortnite', 'fortnite', 'bolt', '#9D4DBB', 'Fortnite competitivo e eventos'),
('FIFA / EA FC', 'ea-fc', 'futbol', '#1A6C37', 'EA Sports FC - esports e novidades'),
('Geral', 'geral', 'newspaper', '#DC2626', 'Notícias gerais do mundo esports');

-- =============================================
-- Notícias de Exemplo
-- =============================================
INSERT INTO noticias (titulo, slug, resumo, conteudo, imagem_url, categoria_id, autor_id, destaque, status) VALUES
(
    'LOUD vence o VCT Americas e garante vaga no Champions',
    'loud-vence-vct-americas',
    'A equipe brasileira LOUD conquistou o título do VCT Americas após uma final eletrizante contra a Sentinels.',
    '<p>A <strong>LOUD</strong> mais uma vez mostrou porque é uma das maiores organizações de esports do Brasil. Em uma final épica contra a Sentinels, a equipe brasileira venceu por 3-1 e garantiu sua vaga no Valorant Champions.</p><p>O destaque da partida ficou por conta do jogador aspas, que entregou performances incríveis em todos os mapas jogados. A torcida brasileira foi à loucura nas redes sociais.</p><p>Com essa conquista, a LOUD se consolida como uma das principais forças do cenário competitivo de Valorant no mundo.</p>',
    'https://placehold.co/1200x600/DC2626/FFFFFF?text=LOUD+VCT+Americas',
    3, 1, TRUE, 'publicado'
),
(
    'Campeonato Brasileiro de League of Legends bate recorde de audiência',
    'cblol-recorde-audiencia',
    'A final do CBLOL 2026 registrou mais de 1 milhão de espectadores simultâneos, novo recorde para o cenário brasileiro.',
    '<p>O <strong>CBLOL 2026</strong> atingiu um marco histórico durante sua grande final. Com mais de 1 milhão de espectadores simultâneos, o campeonato brasileiro de League of Legends superou todos os recordes anteriores.</p><p>A Riot Games Brasil celebrou o feito nas redes sociais, destacando o crescimento contínuo do cenário competitivo no país.</p><p>Os números consolidam o Brasil como um dos maiores mercados de esports da América Latina.</p>',
    'https://placehold.co/1200x600/C89B3C/FFFFFF?text=CBLOL+2026',
    1, 1, TRUE, 'publicado'
),
(
    'CS2 anuncia Major no Brasil para 2026',
    'cs2-major-brasil-2026',
    'A Valve confirmou que o próximo Major de Counter-Strike 2 será realizado no Brasil, em São Paulo.',
    '<p>É oficial! A <strong>Valve</strong> confirmou que o próximo Major de CS2 será realizado em São Paulo, Brasil. O evento está programado para o segundo semestre de 2026.</p><p>Esta será a primeira vez que o Brasil sediará um Major de Counter-Strike, um dos eventos mais prestigiados do cenário competitivo de FPS.</p><p>A expectativa é de que o evento atraia milhares de fãs de todo o mundo para a capital paulista.</p>',
    'https://placehold.co/1200x600/DE9B35/FFFFFF?text=CS2+Major+Brasil',
    2, 1, TRUE, 'publicado'
),
(
    'Free Fire World Series 2026 terá premiação recorde',
    'ffws-2026-premiacao-recorde',
    'A Garena anunciou que o FFWS 2026 terá a maior premiação da história do Free Fire competitivo.',
    '<p>A <strong>Garena</strong> acaba de anunciar que o Free Fire World Series 2026 contará com uma premiação total de US$ 5 milhões, a maior da história do jogo.</p><p>O torneio reunirá as melhores equipes de todas as regiões do mundo em uma competição épica pelo título mundial.</p>',
    'https://placehold.co/1200x600/FF5722/FFFFFF?text=FFWS+2026',
    4, 1, FALSE, 'publicado'
),
(
    'Nova atualização de Fortnite traz modo competitivo renovado',
    'fortnite-modo-competitivo-renovado',
    'Epic Games revelou grandes mudanças no sistema competitivo de Fortnite para a nova temporada.',
    '<p>A <strong>Epic Games</strong> anunciou uma reformulação completa do modo competitivo de Fortnite. As mudanças incluem um novo sistema de ranking, formato de torneios atualizado e premiações maiores.</p><p>A comunidade competitiva recebeu as novidades com entusiasmo, destacando que as mudanças devem tornar o cenário mais acessível para novos jogadores.</p>',
    'https://placehold.co/1200x600/9D4DBB/FFFFFF?text=Fortnite+Competitive',
    5, 1, FALSE, 'publicado'
),
(
    'Brasil domina o cenário mundial de esports em 2026',
    'brasil-domina-esports-2026',
    'Equipes brasileiras conquistaram títulos em múltiplos jogos, consolidando o país como potência dos esports.',
    '<p>O ano de 2026 está sendo histórico para os <strong>esports brasileiros</strong>. Com conquistas em Valorant, League of Legends, Free Fire e CS2, o Brasil se firma como uma das maiores potências do cenário competitivo mundial.</p><p>Organizações como LOUD, FURIA, paiN Gaming e MIBR têm representado o país com excelência nos maiores palcos internacionais.</p><p>O crescimento do investimento no setor e a paixão da torcida brasileira são apontados como fatores-chave para este sucesso.</p>',
    'https://placehold.co/1200x600/DC2626/FFFFFF?text=Brasil+Esports+2026',
    7, 1, TRUE, 'publicado'
);

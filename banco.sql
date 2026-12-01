-- ==========================================
-- ESTRUTURA DAS TABELAS - TOCA DA BRUXA
-- ==========================================

CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    cargo VARCHAR(20) NOT NULL DEFAULT 'garcom'
);

CREATE TABLE jogos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    descricao TEXT,
    jogadores VARCHAR(30) NOT NULL,
    duracao VARCHAR(30) NOT NULL,
    imagem VARCHAR(255),
    status VARCHAR(20) NOT NULL DEFAULT 'disponivel',
    ativo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE cardapio (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(30) NOT NULL,
    descricao TEXT,
    preco NUMERIC(10, 2) NOT NULL CHECK (preco >= 0),
    imagem VARCHAR(255),
    ativo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE mesas (
    id SERIAL PRIMARY KEY,
    numero INT UNIQUE NOT NULL,
    pin_atual VARCHAR(6),
    status VARCHAR(20) NOT NULL DEFAULT 'livre'
);

CREATE TABLE comandas (
    id SERIAL PRIMARY KEY,
    nome_cliente VARCHAR(100) NOT NULL,
    senha_simples VARCHAR(255) NOT NULL,
    mesa_id INT NOT NULL REFERENCES mesas(id),
    status VARCHAR(20) NOT NULL DEFAULT 'aberta',
    data_abertura TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_fechamento TIMESTAMP
);

CREATE TABLE pedidos_comida (
    id SERIAL PRIMARY KEY,
    comanda_id INT NOT NULL REFERENCES comandas(id),
    item_cardapio_id INT NOT NULL REFERENCES cardapio(id),
    quantidade INT NOT NULL DEFAULT 1 CHECK (quantidade > 0),
    preco_unitario NUMERIC(10, 2) NOT NULL CHECK (preco_unitario >= 0),
    observacao TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente',
    data_pedido TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE alugueis_jogos (
    id SERIAL PRIMARY KEY,
    mesa_id INT NOT NULL REFERENCES mesas(id),
    jogo_id INT NOT NULL REFERENCES jogos(id),
    data_inicio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_fim TIMESTAMP
);

-- ==========================================
-- DADOS FICTÍCIOS PARA TESTE
-- ==========================================

-- 1. Equipe (Senha padrão: 123456)
INSERT INTO usuarios (nome, email, senha_hash, cargo) VALUES
('Morgana (Admin)', 'admin@tocadabruxa.com', '$2y$10$wT.y.S8M2hX4b9G0vJ1zOeO1R7kP6qL3mN8wE5rT2yU9iO0pA1sD2', 'admin'),
('Lucas Garçom', 'lucas@tocadabruxa.com', '$2y$10$wT.y.S8M2hX4b9G0vJ1zOeO1R7kP6qL3mN8wE5rT2yU9iO0pA1sD2', 'garcom'),
('Beatriz Garçonete', 'bia@tocadabruxa.com', '$2y$10$wT.y.S8M2hX4b9G0vJ1zOeO1R7kP6qL3mN8wE5rT2yU9iO0pA1sD2', 'garcom');

-- 2. Catálogo de Jogos
INSERT INTO jogos (nome, categoria, descricao, jogadores, duracao, imagem, status, ativo) VALUES
('Catan', 'Estratégia', 'Colonize a ilha de Catan negociando recursos e construindo estradas e cidades.', '3 a 4 jogadores', '60 a 90 min', 'catan.jpg', 'disponivel', TRUE),
('Zombicide', 'Cooperativo', 'Jogo cooperativo de sobrevivência contra hordas de zumbis em cenários urbanos.', '1 a 6 jogadores', '60 min', 'zombicide.jpg', 'alugado', TRUE),
('Dixit', 'Party Game', 'Jogo festivo de cartas ilustradas onde a criatividade e a dedução definem os pontos.', '3 a 8 jogadores', '30 min', 'dixit.jpg', 'disponivel', TRUE),
('Ticket to Ride', 'Estratégia', 'Construa linhas ferroviárias conectando cidades da América do Norte.', '2 a 5 jogadores', '45 a 60 min', 'ticket.jpg', 'disponivel', TRUE),
('Coup', 'Party Game', 'Blefe, manipulação e intriga política em partidas rápidas.', '2 a 6 jogadores', '15 min', 'coup.jpg', 'alugado', TRUE),
('War (Edição Antiga)', 'Estratégia', 'Jogo inativo apenas para testar o filtro de registros ativos.', '3 a 6 jogadores', '120 min', NULL, 'disponivel', FALSE);

-- 3. Cardápio
INSERT INTO cardapio (nome, categoria, descricao, preco, imagem, ativo) VALUES
('Caldeirão de Batatas Rústicas', 'Porções', 'Batatas crocantes com alecrim, páprica defumada e molho cheddar da casa.', 32.90, 'batatas.jpg', TRUE),
('Hambúrguer do Feiticeiro', 'Lanches', 'Pão brioche, blend 180g, queijo brie empanado, geleia de pimenta e bacon.', 38.50, 'burger.jpg', TRUE),
('Poção de Mana (Soda Italiana)', 'Bebidas', 'Xarope artesanal de curaçau blue, limão siciliano e água com gás.', 16.00, 'pocao_mana.jpg', TRUE),
('Poção de Vida (Frutas Vermelhas)', 'Bebidas', 'Soda artesanal de morango, amora e framboesa com hortelã.', 16.00, 'pocao_vida.jpg', TRUE),
('Brownie da Floresta Negra', 'Sobremesas', 'Brownie meio amargo quente com bola de sorvete de creme e calda de chocolate.', 22.00, 'brownie.jpg', TRUE);

-- 4. Mesas
INSERT INTO mesas (numero, pin_atual, status) VALUES
(1, NULL, 'livre'),
(2, '4829', 'ocupada'),
(3, NULL, 'livre'),
(4, '9150', 'ocupada'),
(5, NULL, 'livre');

-- 5. Comandas (Senha rápida: 1234)
INSERT INTO comandas (nome_cliente, senha_simples, mesa_id, status) VALUES
('Eduarda', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQ16.E1.aG2R.Z6y8X7w9V0u1T2s3', 2, 'aberta'),
('Rafael', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQ16.E1.aG2R.Z6y8X7w9V0u1T2s3', 2, 'aberta'),
('Mariana', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQ16.E1.aG2R.Z6y8X7w9V0u1T2s3', 4, 'aberta');

-- 6. Pedidos de Comida
INSERT INTO pedidos_comida (comanda_id, item_cardapio_id, quantidade, preco_unitario, observacao, status) VALUES
(1, 2, 1, 38.50, 'Ponto da carne ao ponto para bem', 'entregue'),
(1, 3, 1, 16.00, 'Com bastante gelo', 'entregue'),
(2, 1, 1, 32.90, 'Molho à parte', 'pendente'),
(3, 4, 2, 16.00, NULL, 'pendente'),
(3, 5, 1, 22.00, NULL, 'pendente');

-- 7. Aluguéis de Jogos Ativos
INSERT INTO alugueis_jogos (mesa_id, jogo_id, data_fim) VALUES
(2, 2, NULL),
(4, 5, NULL);
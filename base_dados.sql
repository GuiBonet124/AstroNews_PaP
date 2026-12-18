
CREATE DATABASE IF NOT EXISTS astronews_pap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE astronews_pap;


CREATE TABLE IF NOT EXISTS utilizadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    palavra_passe VARCHAR(255) NOT NULL,
    tipo VARCHAR(20) NOT NULL DEFAULT 'utilizador'
);


CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL UNIQUE,
    categoria VARCHAR(100) NOT NULL,
    resumo TEXT NOT NULL,
    conteudo TEXT NOT NULL,
    imagem VARCHAR(255) DEFAULT '',
    data_publicacao DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO utilizadores (nome, email, palavra_passe, tipo) VALUES
('Administrador', 'admin@astronews.pt', '123', 'admin');


INSERT IGNORE INTO noticias (titulo, categoria, resumo, conteudo, imagem) VALUES
(
    'Telescópio James Webb Deteta Novo Exoplaneta Oceânico',
    'Exoplanetas',
    'A NASA confirmou a presença de moléculas de carbono e possível água líquida num planeta a 120 anos-luz da Terra.',
    'O Telescópio Espacial James Webb (JWST) voltou a fazer história ao analisar a atmosfera do exoplaneta K2-18b. Os dados revelaram a presença de metano e dióxido de carbono, reforçando a hipótese de existir um oceano sob uma atmosfera rica em hidrogénio. Esta descoberta abre novas portas na procura por vida fora do Sistema Solar.',
    'jwst.jpg'
),
(
    'Missão Artemis Prepara Regresso Humano à Lua',
    'Exploração Espacial',
    'Engenheiros concluíram com sucesso os testes ao foguetão SLS no Centro Espacial Kennedy para a próxima viagem lunar.',
    'A campanha de regresso humano à superfície lunar entrou na sua fase decisiva. O foguetão Space Launch System (SLS) e a cápsula Orion passaram por todos os testes criogénicos na Flórida, preparando o caminho para a próxima tripulação orbitar e aterrar no polo sul lunar.',
    'artemis.jpg'
),
(
    'Perseverance Continua a Explorar a Superfície de Marte',
    'Tecnologia',
    'O rover da NASA recolhe novas amostras de rochas na cratera Jezero para futura análise na Terra.',
    'O rover Perseverance continua a recolher núcleos de rocha e rególito em Marte, procurando sinais de antiga atividade microbiana e ajudando a preparar o caminho para a exploração humana do Planeta Vermelho.',
    'perseverance.jpg'
),
(
    'Nebulosa de Órion Observada em Detalhe',
    'Astronomia',
    'Uma das regiões de formação estelar mais brilhantes e próximas da Terra continua a fascinar astrónomos.',
    'Localizada a cerca de 1.344 anos-luz da Terra, a Nebulosa de Órion (M42) é um berçário estelar onde novas estrelas e sistemas planetários estão a nascer a partir de nuvens de gás e poeira cósmica.',
    'orion.jpg'
);

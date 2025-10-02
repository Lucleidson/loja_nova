-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS loja_nova;
USE loja_nova;

-- Criação da tabela users
CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(20) PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

-- Criação da tabela products
CREATE TABLE IF NOT EXISTS products (
    id VARCHAR(20) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    details TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_01 VARCHAR(255),
    category VARCHAR(50),
    stock INT DEFAULT 0
);

-- Criação da tabela orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(20) NOT NULL,
    placed_on DATETIME NOT NULL,
    status VARCHAR(20) NOT NULL,
    name VARCHAR(50) NOT NULL,
    number VARCHAR(20) NOT NULL,
    email VARCHAR(50) NOT NULL,
    method VARCHAR(50) NOT NULL,
    address_type VARCHAR(50) NOT NULL,
    flat VARCHAR(100) NOT NULL,
    street VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    country VARCHAR(50) NOT NULL,
    zip VARCHAR(20) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Criação da tabela order_details
CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id VARCHAR(20) NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    product_image VARCHAR(255),
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Limpar dados existentes na tabela products
DELETE FROM products;

-- Inserir dados iniciais na tabela products com descrições detalhadas
INSERT INTO products (id, name, details, price, image_01, category, stock) VALUES
('prod1', 'Auriculares BTS Premium', 'Auriculares oficiais do BTS com qualidade premium. Design ergonômico com almofadas de espuma memory foam para conforto prolongado. Drivers de 40mm para som cristalino. Cabo de 1.2m com controle remoto integrado. Inclui estojo protetor e adaptador para fones de ouvido. Compatível com dispositivos iOS e Android. Peso: 180g. Cor: Preto com detalhes dourados.', 65.00, 'auricular.jpeg', 'accessories', 20),
('prod2', 'Bonecos BTS Colecionáveis', 'Bonecos colecionáveis oficiais dos 7 membros do BTS (RM, Jin, Suga, J-Hope, Jimin, V, Jungkook). Cada boneco mede 15cm de altura com detalhes realistas. Feitos em PVC de alta qualidade, articulados nas juntas principais. Inclui base de exibição personalizada para cada membro. Embalagem colecionável com certificado de autenticidade. Ideal para fãs e colecionadores.', 35.00, 'bonecos.jpeg', 'collectibles', 25),
('prod3', 'Caixa de Presente BTS', 'Linda caixa de presente com tema BTS, perfeita para presentear fãs. Design elegante com logotipo oficial da banda. Dimensões: 25x20x10cm. Material: Papel cartão premium com acabamento brilhante. Inclui laço de cetim rosa e cartão personalizado. Ideal para guardar lembranças, acessórios ou como presente vazio. Capacidade para até 2kg.', 15.99, 'caixadepresente.webp', 'accessories', 50),
('prod15', 'Garrafa BTS Oficial', 'Garrafa oficial do BTS com design exclusivo. Capacidade de 500ml. Material: Aço inoxidável duplo para manter bebidas quentes ou frias por até 12 horas. Tampa à prova de vazamentos com abertura fácil. Design com foto oficial do grupo. Ideal para uso diário, academia ou viagens. Peso: 280g. Cores disponíveis: Preto e Branco.', 20.00, 'garrafa.webp', 'accessories', 30),
('prod5', 'Camisa BTS Official', 'Camisa oficial do BTS com design exclusivo da era atual. Tecido 100% algodão orgânico, macio e confortável. Estampa de alta qualidade que não desbota. Corte moderno com mangas curtas. Disponível em tamanhos S, M, L, XL. Lavagem: Máquina em água fria. Importada da Coreia do Sul. Certificada como produto oficial.', 45.00, 'Camisa.jpg', 'clothes', 30),
('prod6', 'Capa Phone BTS', 'Capa protetora para smartphone com design oficial do BTS. Compatível com iPhone e Samsung Galaxy. Material: TPU flexível com camada interna em microfibra. Proteção contra arranhões e impactos leves. Design com foto oficial do grupo. Fácil instalação e remoção. Inclui película de proteção de tela. Espessura: 0.8mm.', 12.99, 'capaphone.jpg', 'accessories', 40),
('prod7', 'Casaco BTS', 'Casaco oficial da banda BTS da coleção inverno. Tecido impermeável com forro interno térmico. Design com logotipo bordado nas costas. Capuz ajustável com cordão. Bolsos frontais com zíper. Disponível em tamanhos M, L, XL. Material: Poliéster 80%, Algodão 20%. Importado da Coreia. Ideal para clima frio. Peso: 850g.', 75.00, 'casaco.jpeg', 'clothes', 8),
('prod8', 'Luz LED BTS', 'Luz LED com logotipo oficial do BTS. Design moderno com base USB para mesa. Intensidade de luz ajustável (3 níveis). Cor da luz: Branco quente. Alimentação: USB 5V. Dimensões: 15x15x20cm. Material: Plástico ABS resistente. Ideal para decoração de quarto, mesa de estudo ou mesa de trabalho. Consumo: 3W máximo.', 25.99, 'luz led.webp', 'accessories', 30),
('prod9', 'Luz Ambiente BTS', 'Luz decorativa ambiente com tema BTS. Design elegante com lâmpada LED integrada. Muda automaticamente de cor a cada 10 segundos. 7 cores disponíveis. Controle remoto incluído. Dimensões: 20x20x25cm. Material: Cerâmica pintada à mão. Ideal para quarto, sala de estar ou escritório. Alimentação: 3 pilhas AA (não incluídas).', 19.99, 'luz1.webp', 'accessories', 35),
('prod10', 'Mala BTS Design', 'Mala de viagem com design exclusivo do BTS. Capacidade de 30L. Material: Poliéster resistente à água. Rodas giratórias 360° para fácil manuseio. Alças ergonômicas ajustáveis. Compartimentos internos organizados. Dimensões: 55x35x25cm. Peso: 2.8kg. Inclui cadeado TSA. Ideal para viagens curtas ou longas.', 120.00, 'mala.webp', 'accessories', 12),
('prod11', 'Kit Malas BTS', 'Conjunto de 3 malas pequenas com design BTS. Inclui: 1 mochila escolar (30x25x15cm), 1 bolsa transversal (35x15x10cm), 1 nécessaire (20x15x10cm). Material: Nylon resistente. Design coordenado com tema BTS. Bolsos internos e externos. Alças ajustáveis. Peso total: 1.2kg. Perfeito para estudante ou profissional.', 55.00, 'malas.jpeg', 'accessories', 18),
('prod12', 'Porta-chave BTS', 'Porta-chave oficial dos membros do BTS. Design colecionável com chaveiro de cada membro. Material: Metal esmaltado. Argola resistente de 3cm. Inclui chaveiro extra com logotipo do grupo. Peso: 45g. Ideal para chaves de casa, carro ou mochila. Embalagem presenteável. Certificado de autenticidade incluído.', 8.99, 'portachave.webp', 'accessories', 60),
('prod13', 'Caneca BTS Premium', 'Caneca com design exclusivo do BTS. Capacidade de 350ml. Material: Cerâmica de alta qualidade. Design com foto oficial do grupo. Interior branco para melhor visualização. Asa ergonômica. Adequada para micro-ondas e lava-louças. Diâmetro: 8.5cm, Altura: 9.5cm. Peso: 320g. Ideal para café, chá ou chocolate quente.', 18.50, 'pro.caneca.webp', 'accessories', 45),
('prod14', 'Pulseira BTS Official', 'Pulseira oficial da banda BTS. Design elegante com pingente oficial. Material: Couro sintético com detalhes metálicos. Fecho magnético resistente. Diâmetro ajustável de 16-20cm. Peso: 25g. Inclui certificado de autenticidade. Ideal para uso diário. Cor: Preto com detalhes dourados. Resistente à água e suor.', 12.00, 'pulsera.webp', 'accessories', 55),
('prod16', 'Poster BTS Official', 'Poster oficial do BTS em alta resolução. Dimensões: 60x90cm. Papel fotográfico premium 200g/m². Design exclusivo da era atual. Laminação brilhante para proteção. Ideal para decoração de quarto ou escritório. Inclui envelope protetor. Importado da Coreia do Sul. Certificado de autenticidade incluído.', 15.00, 'poster_bts.jpg', 'decor', 40),
('prod17', 'Album BTS - Proof', 'Álbum completo "Proof" do BTS. Inclui 3 CDs, photobook de 168 páginas, 4 photocards aleatórias, 1 postcard aleatório, 1 sticker pack e 1 poster dobrável. Conteúdo em coreano. Versão Standard. Material premium com acabamento de luxo. Ideal para colecionadores. Peso: 1.8kg.', 85.00, 'album_proof.jpg', 'music', 15),
('prod18', 'Photocard BTS Set', 'Conjunto de 7 photocards oficiais do BTS, uma de cada membro. Tamanho: 5.4x8.6cm. Papel fotográfico glossy de alta qualidade. Design exclusivo da era atual. Inclui envelope protetor colecionável. Perfeito para troca entre fãs. Certificado de autenticidade. Importado da Coreia.', 22.00, 'photocards.jpg', 'collectibles', 35),
('prod19', 'Mochila BTS Official', 'Mochila oficial do BTS com design exclusivo. Capacidade de 25L. Material: Nylon resistente à água. Compartimentos organizados com bolsos internos. Alças ergonômicas acolchoadas. Design com logotipo bordado. Dimensões: 45x30x20cm. Peso: 650g. Ideal para uso escolar ou trabalho. Cor: Preto com detalhes coloridos.', 65.00, 'mochila_bts.jpg', 'accessories', 22),
('prod20', 'Lightstick BTS Official', 'Lightstick oficial do BTS (versão 4). Design compacto e leve. Bateria recarregável via USB. 4 modos de iluminação diferentes. Controle remoto incluído. Material: Plástico ABS resistente. Dimensões: 25x8x8cm. Peso: 280g. Inclui cabo USB e manual de instruções. Compatível com shows oficiais.', 45.00, 'lightstick.jpg', 'accessories', 28),
('prod21', 'Towel BTS Official', 'Toalha oficial do BTS com design exclusivo. Dimensões: 70x140cm. Material: Microfibra ultra absorvente. Design com foto oficial do grupo. Bordas costuradas para durabilidade. Ideal para uso após banho ou praia. Peso: 320g. Lavagem: Máquina em água fria. Importada da Coreia do Sul.', 25.00, 'toalha_bts.jpg', 'accessories', 30),
('prod22', 'Keychain BTS Special', 'Chaveiro especial do BTS com design limitado. Inclui pingente de acrílico transparente com foto oficial. Argola de metal resistente. Design colecionável da era "Butter". Peso: 35g. Inclui cartão colecionável. Ideal para bolsas ou chaves. Embalagem premium. Certificado de autenticidade incluído.', 14.00, 'keychain_special.jpg', 'accessories', 50),
('prod23', 'Hoodie BTS Official', 'Moletom oficial do BTS com capuz. Tecido 80% algodão, 20% poliéster. Design exclusivo da era atual. Capuz ajustável. Bolsos canguru frontais. Disponível em tamanhos M, L, XL. Importado da Coreia. Ideal para uso casual. Peso: 580g. Lavagem: Máquina em água fria.', 70.00, 'hoodie_bts.jpg', 'clothes', 20),
('prod24', 'Phone Case BTS Limited', 'Capa de telefone limitada do BTS. Design exclusivo não disponível em outros lugares. Compatível com iPhone 12/13/14 e Samsung Galaxy S21/S22/S23. Material: TPU premium com camada protetora. Instalação fácil. Inclui película de tela. Espessura: 0.7mm. Design com holografia especial.', 18.00, 'phone_case_limited.jpg', 'accessories', 25),
('prod25', 'Notebook BTS Official', 'Caderno oficial do BTS com design exclusivo. 120 páginas pautadas. Capa dura com design fotográfico. Tamanho: A5 (14.8x21cm). Papel 80g/m² de alta qualidade. Inclui elástico marcador e bolso interno. Ideal para anotações ou diário. Importado da Coreia. Peso: 280g.', 16.00, 'notebook_bts.jpg', 'stationery', 40);

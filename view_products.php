<?php

// Inicia a sessão para gerenciar dados do usuário (como carrinho de compras)
session_start();

// Inclui o arquivo de conexão com o banco de dados
// Verifica se o arquivo existe antes de incluir para evitar erros
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    die('Erro: Arquivo connection.php não encontrado.');
}

// Tenta executar uma consulta SQL para buscar todos os produtos da tabela 'products'
// Usa PDO para segurança e tratamento de erros
try {
    $stmt = $conn->prepare("SELECT * FROM products");
    $stmt->execute();
    // Busca todos os resultados como um array associativo
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Em caso de erro na consulta, exibe a mensagem e para a execução
    die("Erro ao buscar produtos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Produtos BTS</title>
    <link rel="stylesheet" href="style.css" />
    <script src="https://kit.fontawesome.com/f2fc84595d.js" crossorigin="anonymous"></script>
</head>
<body>
    <?php include 'componentes/header.php'; ?>

    <div class="main">
        <div class="banner">
            <h1>Produtos</h1>
        </div>
        <div class="title2">
            <a href="home.php">Home</a><span>Produtos</span>
        </div>

        <section class="products">
            <div class="box-container">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="box">
                    <?php
                    // Define o caminho completo da imagem no servidor
                    $image_path = __DIR__ . "/uploaded_img/" . $product['image_01'];
                    // Verifica se o arquivo de imagem existe para evitar erros de exibição
                    if (file_exists($image_path)) {
                        $src = "uploaded_img/" . $product['image_01'];
                    } else {
                        // Caso a imagem não exista, pode-se usar um placeholder ou deixar vazio
                        $src = ""; // ou um placeholder
                    }
                    ?>
                    <!-- Exibe a imagem do produto -->
                    <img src="<?= $src ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                    <!-- Exibe o nome do produto -->
                    <h3 class="name"><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="flex">
                        <!-- Exibe o preço formatado com duas casas decimais e vírgula -->
                        <p class="price">€<?= number_format($product['price'], 2, ',', '.') ?></p>
                    </div>
                    <!-- Formulário para adicionar o produto ao carrinho -->
                    <form method="post" action="cart.php">
                        <!-- Campos ocultos para enviar dados do produto -->
                        <input type="hidden" name="pid" value="<?= htmlspecialchars($product['id']) ?>" />
                        <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>" />
                        <input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>" />
                        <input type="hidden" name="image" value="<?= htmlspecialchars($product['image_01']) ?>" />
                        <input type="hidden" name="qty" value="1" />
                        <!-- Botão para adicionar ao carrinho -->
                        <button type="submit" name="add_to_cart" class="btn">Adicionar ao carrinho</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty">Nenhum produto disponível.</p>
        <?php endif; ?>
            </div>
        </section>
    </div>

    <?php include 'componentes/footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>

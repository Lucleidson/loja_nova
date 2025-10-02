<?php
session_start();
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    die('Erro: Arquivo connection.php não encontrado.');
}

// Buscar todos os produtos
try {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY category, name");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar produtos: " . $e->getMessage());
}

// Agrupar produtos por categoria
$categories = [];
foreach ($products as $product) {
    $categories[$product['category']][] = $product;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Added minimal styles to ensure catalog-container and related classes are styled */
        .catalog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .category-section {
            margin-bottom: 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        .category-header {
            background: linear-gradient(135deg, #ff6b9d, #c44569);
            color: white;
            padding: 15px 20px;
            font-size: 1.5em;
            font-weight: bold;
            text-transform: capitalize;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .product-card {
            border: 1px solid #eee;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-image {
            width: 100%;
            height: 200px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 0.9em;
        }
        .product-info {
            padding: 15px;
        }
        .product-name {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        .product-price {
            font-size: 1.3em;
            color: #ff6b9d;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .product-stock {
            color: #28a745;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .product-details {
            color: #666;
            font-size: 0.9em;
            line-height: 1.4;
            margin-bottom: 15px;
            max-height: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-id {
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8em;
            color: #666;
            display: inline-block;
        }
        .stats-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #ff6b9d;
        }
        .stat-label {
            color: #666;
            font-size: 0.9em;
        }
    </style>
    <title>Catálogo de Produtos - Loja BTS</title>

</head>
<body>
    <?php include 'componentes/header.php'; ?>

    <div class="main">
        <div class="banner">
            <h1>Catálogo Completo de Produtos BTS</h1>
        </div>

        <div class="catalog-container">
            <!-- Estatísticas Gerais -->
            <div class="stats-summary">
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($products); ?></div>
                    <div class="stat-label">Total de Produtos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($categories); ?></div>
                    <div class="stat-label">Categorias</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">€<?php echo number_format(array_sum(array_column($products, 'price')), 2, ',', '.'); ?></div>
                    <div class="stat-label">Valor Total do Estoque</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo array_sum(array_column($products, 'stock')); ?></div>
                    <div class="stat-label">Unidades em Estoque</div>
                </div>
            </div>

            <?php foreach ($categories as $category => $category_products): ?>
                <div class="category-section">
                    <div class="category-header">
                        <?php
                        $category_names = [
                            'accessories' => 'Acessórios',
                            'clothes' => 'Roupas',
                            'collectibles' => 'Colecionáveis',
                            'decor' => 'Decoração',
                            'music' => 'Música',
                            'stationery' => 'Papelaria'
                        ];
                        echo $category_names[$category] ?? ucfirst($category);
                        ?> (<?php echo count($category_products); ?> produtos)
                    </div>

                    <div class="products-grid">
                        <?php foreach ($category_products as $product): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <?php if ($product['image_01']): ?>
                                        <img src="uploaded_img/<?php echo $product['image_01']; ?>" alt="<?php echo $product['name']; ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    <?php else: ?>
                                        Sem Imagem
                                    <?php endif; ?>
                                </div>

                                <div class="product-info">
                                    <div class="product-name"><?php echo $product['name']; ?></div>
                                    <div class="product-price">€<?php echo number_format($product['price'], 2, ',', '.'); ?></div>
                                    <div class="product-stock">Estoque: <?php echo $product['stock']; ?> unidades</div>
                                    <div class="product-details"><?php echo substr($product['details'], 0, 150) . '...'; ?></div>
                                    <div class="product-id">ID: <?php echo $product['id']; ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include 'componentes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    die('Erro: Arquivo connection.php não encontrado.');
}

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('location:login.php');
    exit();
}

$message = [];

// Handle add product
if (isset($_POST['add_product'])) {
    $id = unique_id();
    $name = $_POST['name'];
    $details = $_POST['details'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_img/' . $image_name;
        if (move_uploaded_file($image_tmp, $image_folder)) {
            $image = $image_name;
        }
    }

    try {
        $stmt = $conn->prepare("INSERT INTO products (id, name, details, price, image_01, category, stock) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $name, $details, $price, $image, $category, $stock]);
        $message[] = 'Produto adicionado com sucesso!';
    } catch (PDOException $e) {
        $message[] = 'Erro ao adicionar produto: ' . $e->getMessage();
    }
}

// Handle edit product
if (isset($_POST['edit_product'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $details = $_POST['details'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];

    // Handle image upload for edit
    $image_update = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_img/' . $image_name;
        if (move_uploaded_file($image_tmp, $image_folder)) {
            $image_update = ", image_01 = '$image_name'";
        }
    }

    try {
        $stmt = $conn->prepare("UPDATE products SET name = ?, details = ?, price = ?, category = ?, stock = ? $image_update WHERE id = ?");
        $stmt->execute([$name, $details, $price, $category, $stock, $product_id]);
        $message[] = 'Produto atualizado com sucesso!';
    } catch (PDOException $e) {
        $message[] = 'Erro ao atualizar produto: ' . $e->getMessage();
    }
}

// Handle delete product
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$delete_id]);
        $message[] = 'Produto deletado com sucesso!';
    } catch (PDOException $e) {
        $message[] = 'Erro ao deletar produto: ' . $e->getMessage();
    }
}

// Fetch products
try {
    $stmt = $conn->prepare("SELECT * FROM products");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar produtos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gerenciar Produtos - Administração</title>
</head>
<body>
    <?php include 'componentes/header.php'; ?>

    <div class="main">
        <div class="banner">
            <h1>Gerenciar Produtos</h1>
        </div>

        <div class="admin-container">
            <?php include 'componentes/admin_nav.php'; ?>

            <div class="admin-main">
                <?php if(!empty($message)): ?>
                    <div class="message">
                        <?php foreach($message as $msg): ?>
                            <p><?= $msg ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <section class="admin-products">
                    <div class="add-product">
                        <h2>Adicionar Novo Produto</h2>
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="text" name="name" placeholder="Nome do produto" required>
                            <textarea name="details" placeholder="Detalhes" required></textarea>
                            <input type="number" step="0.01" name="price" placeholder="Preço" required>
                            <input type="text" name="category" placeholder="Categoria" required>
                            <input type="number" name="stock" placeholder="Estoque" required>
                            <input type="file" name="image" accept="image/*">
                            <button type="submit" name="add_product" class="btn">Adicionar Produto</button>
                        </form>
                    </div>

                    <div class="products-list">
                        <h2>Lista de Produtos</h2>
                        <div class="box-container">
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $product): ?>
                                    <div class="box">
                                        <img src="uploaded_img/<?= $product['image_01'] ?>" alt="<?= $product['name'] ?>">
                                        <h3><?= $product['name'] ?></h3>
                                        <p>Preço: €<?= number_format($product['price'], 2, ',', '.') ?></p>
                                        <p>Estoque: <?= $product['stock'] ?></p>
                                        <div class="product-actions">
                                            <button class="btn edit-btn" onclick="openEditModal('<?= $product['id'] ?>', '<?= addslashes($product['name']) ?>', '<?= addslashes($product['details']) ?>', '<?= $product['price'] ?>', '<?= $product['category'] ?>', '<?= $product['stock'] ?>')">Editar</button>
                                            <a href="?delete=<?= $product['id'] ?>" class="btn delete-btn" onclick="return confirm('Tem certeza que deseja deletar este produto?')">Deletar</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>Nenhum produto encontrado.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <!-- Modal de Edição -->
                <div id="editModal" class="modal">
                    <div class="modal-content">
                        <span class="close" onclick="closeEditModal()">&times;</span>
                        <h2>Editar Produto</h2>
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="product_id" id="edit_product_id">
                            <input type="text" name="name" id="edit_name" placeholder="Nome do produto" required>
                            <textarea name="details" id="edit_details" placeholder="Detalhes" required></textarea>
                            <input type="number" step="0.01" name="price" id="edit_price" placeholder="Preço" required>
                            <input type="text" name="category" id="edit_category" placeholder="Categoria" required>
                            <input type="number" name="stock" id="edit_stock" placeholder="Estoque" required>
                            <input type="file" name="image" accept="image/*">
                            <small>Deixe em branco para manter a imagem atual</small>
                            <button type="submit" name="edit_product" class="btn">Atualizar Produto</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'componentes/footer.php'; ?>
    <script src="script.js"></script>
    <script>
        function openEditModal(id, name, details, price, category, stock) {
            document.getElementById('edit_product_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_details').value = details;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_category').value = category;
            document.getElementById('edit_stock').value = stock;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>

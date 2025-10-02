
<?php

// Inicia a sessão para gerenciar dados do usuário, como carrinho de compras e informações de login
session_start();

// Inclui o arquivo de conexão com o banco de dados
// Verifica se o arquivo existe antes de incluir para evitar erros
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    echo '<div class="message error">Erro: Arquivo connection.php não encontrado.</div>';
}

// Verifica se o usuário está logado e define o ID do usuário
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

// Se o botão de logout foi pressionado, destrói a sessão e redireciona para a página de login
if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}

    if (isset($_POST['add_to_cart'])) {
        if (!empty($user_id)) {
            $pid = $_POST['pid'];
            $name = $_POST['name'];
            $price = $_POST['price'];
            $image = $_POST['image'];
            $qty = $_POST['qty'];

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$pid])) {
                $warning_msg[] = 'Produto já está no carrinho!';
            } else {
                $_SESSION['cart'][$pid] = [
                    'name' => $name,
                    'price' => $price,
                    'image' => $image,
                    'qty' => $qty
                ];
                $success_msg[] = 'Produto adicionado ao carrinho!';
            }
        } else {
            $error_msg[] = 'Faça login para adicionar ao carrinho!';
        }
    }

    if (isset($_POST['qty']) && isset($_POST['pid'])) {
        $pid = $_POST['pid'];
        $qty = $_POST['qty'];
        
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['qty'] = $qty;
            $success_msg[] = 'Quantidade atualizada!';
        }
    }

    if (isset($_POST['delete_from_cart'])) {
        $pid = $_POST['pid'];
        
        if (isset($_SESSION['cart'][$pid])) {
            unset($_SESSION['cart'][$pid]);
            $success_msg[] = 'Produto removido do carrinho!';
        }
    }

    if (isset($_POST['clear_cart'])) {
        unset($_SESSION['cart']);
        $success_msg[] = 'Carrinho limpo!';
    }

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://kit.fontawesome.com/f2fc84595d.js" crossorigin="anonymous"></script>
    <title>BTS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'componentes/header.php'; ?>
    
    <?php if(!empty($message)): ?>
        <div class="message error">
            <?php foreach($message as $msg): ?>
                <p><?= $msg ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <?php if(!empty($success_msg)): ?>
        <div class="message success">
            <?php foreach($success_msg as $msg): ?>
                <p><?= $msg ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="main">
        <div class="banner">
            <h1>Carrinho</h1>
        </div>
        <div class="title2">
            <a href="home.php">Home</a><span>Carrinho de compra</span>
        </div>
    <section class="cart">
        <h1 class="heading">Carrinho de Compras</h1>
        
        <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
            <div class="box-container">
                <?php
                $grand_total = 0;
                foreach($_SESSION['cart'] as $pid => $product):
                    $subtotal = $product['price'] * $product['qty'];
                    $grand_total += $subtotal;
                ?>
                <div class="box">
                    <img src="uploaded_img/<?= $product['image']; ?>" alt="<?= $product['name']; ?>">
                    <div class="name"><?= $product['name']; ?></div>
                    <div class="flex">
                        <div class="price"><span>€</span><?= number_format($product['price'], 2, ',', '.'); ?></div>
                        <form action="" method="post">
                            <input type="hidden" name="pid" value="<?= $pid; ?>">
                            <input type="number" name="qty" class="qty" min="1" max="99" value="<?= $product['qty']; ?>" onchange="this.form.submit()">
                        </form>
                    </div>
                    <div class="sub-total">Subtotal: <span>€<?= number_format($subtotal, 2, ',', '.'); ?></span></div>
                    <form action="" method="post" class="delete-btn">
                        <input type="hidden" name="pid" value="<?= $pid; ?>">
                        <button type="submit" name="delete_from_cart" onclick="return confirm('Remover este item do carrinho?');">
                            <i class="fas fa-times"></i> Remover
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-total">
                <p>Total do carrinho: <span>€<?= number_format($grand_total, 2, ',', '.'); ?></span></p>
                <a href="checkout.php" class="btn <?= empty($user_id) ? 'disabled' : ''; ?>">Finalizar Compra</a>
            </div>
            
            <?php if(empty($user_id)): ?>
                <p class="empty">Faça login para finalizar a compra!</p>
            <?php endif; ?>
            
        <?php else: ?>
            <p class="empty">Seu carrinho está vazio!</p>
            <a href="view_products.php" class="btn">Continuar Comprando</a>
        <?php endif; ?>
    </section>
    </div>
    <?php include 'componentes/footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
    <?php include 'componentes/alert.php'; ?>
</body>
</html>
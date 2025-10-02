<?php

session_start();
$message = [];
$success_msg = [];
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    echo '<div class="message error">Erro: Arquivo connection.php não encontrado.</div>';
}
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}

if (isset($_POST['place_order'])) {
    if ($user_id == '') {
        $message[] = 'Por favor, faça login para finalizar o pedido!';
    } elseif (empty($_SESSION['cart'])) {
        $message[] = 'Seu carrinho está vazio!';
    } else {
        $name = $_POST['name'];
        $number = $_POST['number'];
        $email = $_POST['email'];
        $method = $_POST['method'];
        $address_type = $_POST['address_type'];
        $flat = $_POST['flat'];
        $street = $_POST['street'];
        $city = $_POST['city'];
        $country = $_POST['country'];
        $zip = $_POST['zip'];
        $placed_on = date('Y-m-d H:i:s');

     
        $insert_order = $conn->prepare("INSERT INTO `orders` (user_id, placed_on, status, name, number, email, method, address_type, flat, street, city, country, zip) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_order->execute([$user_id, $placed_on, 'pending', $name, $number, $email, $method, $address_type, $flat, $street, $city, $country, $zip]);
        $order_id = $conn->lastInsertId();

        $insert_order_details = $conn->prepare("INSERT INTO `order_details` (order_id, product_id, product_name, product_image, price, quantity) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $product_id => $product) {
            $insert_order_details->execute([
                $order_id,
                $product_id,
                $product['name'],
                $product['image'],
                $product['price'],
                $product['qty']
            ]);
        }

        unset($_SESSION['cart']);

        header('location:view_order.php?get_id=' . $order_id);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://kit.fontawesome.com/f2fc84595d.js" crossorigin="anonymous"></script>
    <title>BTS - Finalização de Pedido</title>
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
            <h1>Confirma</h1>
        </div>
        <div class="title2">
            <a href="home.php">Home</a><span>Finalização</span>
        </div>
        <section class="checkout">
            <div class="title">
                <h2>Finalizar Pedido</h2>
            </div>
                <div class="row">
                    <form method="post">
                        <h3>Informações Pessoais</h3>
                        <div class="flex">
                            <div class="box">
                                <div class="input-field">
                                    <p>Nome <sup>*</sup></p>
                                    <input type="text" name="name" required maxlength="50" placeholder="digite seu nome" class="input">
                                </div>
                                   <div class="input-field">
                                    <p>Número<sup>*</sup></p>
                                    <input type="number" name="number" required maxlength="10" placeholder="digite seu número" class="input">
                                </div>
                                   <div class="input-field">
                                    <p>Email <sup>*</sup></p>
                                    <input type="email" name="email" required maxlength="50" placeholder="digite seu email" class="input">
                                </div>
                                   <div class="input-field">
                                    <p>Pagamento<sup>*</sup></p>
                                    <select name="method" class="input">
                                        <option value="mbway">MBWAY</option>
                                        <option value="pix">Pix</option>
                                        <option value="boleto">PayPal</option>
                                        <option value="cartao">Cartão Credito</option>
                                        <option value="transferencia">Transferencia Bancaria</option>
                                        <option value="debito">Cartão Debito</option>
                                    </select>
                                </div>
                                <div class="input-field">
                                     <p>Tipo de Endereço<sup>*</sup></p>
                                    <select name="address_type" class="input">
                                        <option value="Home">Casa</option>
                                        <option value="office">Escritório</option>
                                        <option value="other">Outro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="box">
                                <div class="input-field">
                                    <p>Endereço linha 01<sup>*</sup></p>
                                    <input type="text" name="flat" required maxlength="50" placeholder="digite seu endereço" class="input">
                                </div>
                                 <div class="input-field">
                                    <p>Endereço linha 02<sup>*</sup></p>
                                    <input type="text" name="street" required maxlength="50" placeholder="digite numero da casa" class="input">
                                </div>
                                 <div class="input-field">
                                    <p>Nome da Cidade<sup>*</sup></p>
                                    <input type="text" name="city" required maxlength="50" placeholder="digite nome da sua cidade" class="input">
                                </div>
                                 <div class="input-field">
                                    <p>País<sup>*</sup></p>
                                    <input type="text" name="country" required maxlength="50" placeholder="digite o seu pais" class="input">
                                </div>
                                 <div class="input-field">
                                    <p>Codigo Postal<sup>*</sup></p>
                                    <input type="text" name="zip" required maxlength="7" placeholder="9385461" class="input">
                                </div>
                            </div>
                            <button type="submit" name="place_order" class="btn">Finalizar Pedido</button>
                        </div>
                    </form>
                    <div class="summary">
                        <h3>Resumo do Pedido</h3>
                        <div class="box-container">
                            <?php
                                $grand_total=0;
                                if (!empty($_SESSION['cart'])) {
                                    foreach($_SESSION['cart'] as $product_id => $product) {
                                        $sub_total = $product['price'] * $product['qty'];
                                        $grand_total += $sub_total;
                            ?>
                            <div class="flex">
                                <img src="uploaded_img/<?= $product['image']; ?>" alt="<?= $product['name']; ?>">
                                <div>
                                    <h4><?= $product['name']; ?></h4>
                                    <p>Preço: €<?= number_format($product['price'], 2, ',', '.'); ?></p>
                                    <p>Quantidade: <?= $product['qty']; ?></p>
                                    <p>Subtotal: €<?= number_format($sub_total, 2, ',', '.'); ?></p>
                                </div>
                            </div>
                            <?php
                                    }
                                } else {
                                    echo '<p class="empty">Nenhum produto no carrinho para finalizar.</p>';
                                }
                            ?>
                        </div>
                    </div>
                </div>
        </section>
    </div>
    <?php include 'componentes/footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
    <?php include 'componentes/alert.php'; ?>
</body>
</html>

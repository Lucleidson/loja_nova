<?php

session_start();
$message = [];
$success_msg = [];
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    echo '<div class="message error">Erro: Arquivo connection.php não encontrado.</div>';
    exit;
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

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://kit.fontawesome.com/f2fc84595d.js" crossorigin="anonymous"></script>
    <title>BTS - Pagina de Pedidos</title>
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
            <h1>Meus Pedidos</h1>
        </div>
        <div class="title2">
            <a href="home.php">Home</a><span>Pedidos</span>
        </div>
        <section class="products">          
            <div class="box-container">
                        <?php 
                            $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY placed_on DESC");
                            $select_orders->execute([$user_id]);
                            if ($select_orders->rowCount() > 0){
                                $processed_order_ids = [];
                                while ($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)){
                                    if (in_array($fetch_order['id'], $processed_order_ids)) {
                                        continue;
                                    }
                                    $processed_order_ids[] = $fetch_order['id'];
                                    $select_order_details = $conn->prepare("SELECT * FROM `order_details` WHERE order_id = ?");
                                    $select_order_details->execute([$fetch_order['id']]);
                                    if ($select_order_details->rowCount() > 0){
                                        while($fetch_order_detail = $select_order_details->fetch(PDO::FETCH_ASSOC)){
                        ?>
                        <div class="box" <?php if($fetch_order['status']=='canceled'){echo 'style="border:2px solid red";';} ?>>
                            <a href="view_order.php?get_id=<?= $fetch_order['id']; ?>">
                                <p class="date"><i class="fa-solid fa-calendar-days"></i><span><?= $fetch_order['placed_on']; ?></span></p>
                                <div class="row">
                                    <img src="uploaded_img/<?= $fetch_order_detail['product_image']; ?>" alt="<?= $fetch_order_detail['product_name']; ?>" style="width: 100px; height: auto; border-radius: 10px; margin-right: 1rem;">
                                    <h3 class="name"><?= $fetch_order_detail['product_name']; ?></h3>
                                    <p class="price">Preço: €<?= number_format($fetch_order_detail['price'], 2, ',', '.'); ?> x <?= $fetch_order_detail['quantity']; ?></p>
                                    <p class="status" style="color: <?php if($fetch_order['status']=='delivered'){echo 'pink';}elseif($fetch_order['status']=='canceled'){echo 'red';}else{echo 'orange';}?>;"></p>
                                </div>
                            </a>
                        </div>
                        <?php
                                        }
                                    }
                                }
                            } else {
                                echo '<p class="empty">Nenhum pedido encontrado!</p>';
                            }
                        ?>
            </div>
        </section>
    </div>
    <?php include 'componentes/footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
    <?php include 'componentes/alert.php'; ?>
</body>
</html>

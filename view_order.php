<?php
session_start();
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
$is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>BTS - Detalhes do Pedido</title>
    <link rel="stylesheet" href="style.css" />
    <script src="https://kit.fontawesome.com/f2fc84595d.js" crossorigin="anonymous"></script>
</head>
<body>
    <?php include 'componentes/header.php'; ?>

    <div class="main">
        <div class="banner">
            <h1>Detalhes do Pedido</h1>
        </div>
        <div class="title2">
            <a href="orders.php">Pedidos</a><span>Detalhes</span>
        </div>

        <?php
        $content = '';
        if (isset($_GET['get_id'])) {
            $order_id = $_GET['get_id'];

            if ($is_admin) {
                $select_order = $conn->prepare("SELECT * FROM `orders` WHERE id = ?");
                $select_order->execute([$order_id]);
            } else {
                $select_order = $conn->prepare("SELECT * FROM `orders` WHERE id = ? AND user_id = ?");
                $select_order->execute([$order_id, $user_id]);
            }

            if ($select_order->rowCount() > 0) {
                $order = $select_order->fetch(PDO::FETCH_ASSOC);

                $select_order_details = $conn->prepare("SELECT * FROM `order_details` WHERE order_id = ?");
                $select_order_details->execute([$order_id]);

                if ($select_order_details->rowCount() > 0) {
                    $content .= '<section class="products">';
                    $content .= '<div class="box-container">';

                    while ($detail = $select_order_details->fetch(PDO::FETCH_ASSOC)) {
                        $content .= '<div class="box">';
                        $content .= '<img class="order-img" src="uploaded_img/' . htmlspecialchars($detail['product_image']) . '" alt="' . htmlspecialchars($detail['product_name']) . '" />';
                        $content .= '</div>';
                    }

                    $content .= '</div>';
                    $content .= '</section>';

                    $content .= '<div class="cart-total">';
                    $content .= '<p>Status do Pedido: <span style="color: ';
                    if ($order['status'] == 'delivered') {
                        $content .= 'green';
                    } elseif ($order['status'] == 'canceled') {
                        $content .= 'red';
                    } else {
                        $content .= 'orange';
                    }
                    $content .= ';">' . htmlspecialchars(ucfirst($order['status'])) . '</span></p>';
                    $content .= '<p>Data do Pedido: ' . htmlspecialchars($order['placed_on']) . '</p>';
                    $content .= '</div>';
                } else {
                    $content .= '<p class="empty">Nenhum detalhe encontrado para este pedido.</p>';
                }
            } else {
                $content .= '<p class="empty">Pedido não encontrado.</p>';
            }
        } else {
            $content .= '<p class="empty">ID do pedido não fornecido.</p>';
        }

        if (isset($_GET['ajax'])) {
            echo $content;
            exit;
        }
        ?>
        <?php echo $content; ?>
    </div>

    <?php include 'componentes/footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
    <?php include 'componentes/alert.php'; ?>
</body>
</html>

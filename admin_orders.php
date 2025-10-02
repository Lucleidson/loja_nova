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

// Handle update order status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    try {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $order_id]);
        $message[] = 'Status do pedido atualizado com sucesso!';
    } catch (PDOException $e) {
        $message[] = 'Erro ao atualizar status: ' . $e->getMessage();
    }
}

// Fetch orders
try {
    $stmt = $conn->prepare("SELECT * FROM orders ORDER BY placed_on DESC");
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar pedidos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gerenciar Pedidos - Administração</title>
</head>
<body>
    <?php include 'componentes/header.php'; ?>

    <div class="main">
        <div class="banner">
            <h1>Gerenciar Pedidos</h1>
        </div>

        <?php if(!empty($message)): ?>
            <div class="message">
                <?php foreach($message as $msg): ?>
                    <p><?= $msg ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="admin-orders">
            <div class="orders-filters">
                <h2>Filtros de Pedidos</h2>
                <form method="GET" class="filter-form">
                    <select name="status_filter">
                        <option value="">Todos os Status</option>
                        <option value="pending" <?= isset($_GET['status_filter']) && $_GET['status_filter'] == 'pending' ? 'selected' : '' ?>>Pendente</option>
                        <option value="processing" <?= isset($_GET['status_filter']) && $_GET['status_filter'] == 'processing' ? 'selected' : '' ?>>Processando</option>
                        <option value="shipped" <?= isset($_GET['status_filter']) && $_GET['status_filter'] == 'shipped' ? 'selected' : '' ?>>Enviado</option>
                        <option value="delivered" <?= isset($_GET['status_filter']) && $_GET['status_filter'] == 'delivered' ? 'selected' : '' ?>>Entregue</option>
                        <option value="cancelled" <?= isset($_GET['status_filter']) && $_GET['status_filter'] == 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
                    </select>
                    <input type="date" name="date_filter" value="<?= isset($_GET['date_filter']) ? $_GET['date_filter'] : '' ?>">
                    <button type="submit" class="btn">Filtrar</button>
                    <a href="admin_orders.php" class="btn secondary">Limpar Filtros</a>
                </form>
            </div>

            <div class="orders-list">
                <h2>Lista de Pedidos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($orders)): ?>
                            <?php foreach ($orders as $order): ?>
                                <?php
                                // Buscar nome do usuário
                                $user_stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
                                $user_stmt->execute([$order['user_id']]);
                                $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
                                $user_name = $user ? $user['name'] : 'Usuário não encontrado';
                                ?>
                                <tr>
                                    <td><?= $order['id'] ?></td>
                                    <td>
                                        <strong><?= $user_name ?></strong><br>
                                        <small>ID: <?= $order['user_id'] ?></small>
                                    </td>
                                    <td>€<?= number_format($order['total_price'], 2, ',', '.') ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $order['status'] ?>">
                                            <?= ucfirst($order['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($order['placed_on'])) ?></td>
                                    <td>
                                        <button class="btn view-btn" onclick="viewOrderDetails('<?= $order['id'] ?>')">Ver Detalhes</button>
                                        <form action="" method="post" style="display:inline;">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <select name="status" onchange="this.form.submit()">
                                                <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pendente</option>
                                                <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Processando</option>
                                                <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Enviado</option>
                                                <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>Entregue</option>
                                                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">Nenhum pedido encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Modal de Detalhes do Pedido -->
        <div id="orderModal" class="modal">
            <div class="modal-content large-modal">
                <span class="close" onclick="closeOrderModal()">&times;</span>
                <h2>Detalhes do Pedido</h2>
                <div id="orderDetails">
                    <!-- Conteúdo será carregado via AJAX -->
                </div>
            </div>
        </div>
    </div>

    <?php include 'componentes/footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>

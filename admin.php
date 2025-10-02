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

// Buscar estatísticas
try {
    $stmt_users = $conn->prepare("SELECT COUNT(*) as total_users FROM users");
    $stmt_users->execute();
    $total_users = $stmt_users->fetch(PDO::FETCH_ASSOC)['total_users'];

    $stmt_products = $conn->prepare("SELECT COUNT(*) as total_products FROM products");
    $stmt_products->execute();
    $total_products = $stmt_products->fetch(PDO::FETCH_ASSOC)['total_products'];

    $stmt_orders = $conn->prepare("SELECT COUNT(*) as total_orders FROM orders");
    $stmt_orders->execute();
    $total_orders = $stmt_orders->fetch(PDO::FETCH_ASSOC)['total_orders'];

    $stmt_pending_orders = $conn->prepare("SELECT COUNT(*) as pending_orders FROM orders WHERE status = 'pending'");
    $stmt_pending_orders->execute();
    $pending_orders = $stmt_pending_orders->fetch(PDO::FETCH_ASSOC)['pending_orders'];
} catch (PDOException $e) {
    die("Erro ao buscar estatísticas: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Painel de Administração - Loja BTS</title>
</head>
<body>
    <?php include 'componentes/header.php'; ?>

    <div class="main">
        <div class="banner">
            <h1>Painel de Administração</h1>
        </div>

        <section class="admin-dashboard">
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_users; ?></h3>
                        <p>Total de Usuários</p>
                        <span class="stat-change positive">+12% este mês</span>
                    </div>
                    <a href="admin_users.php" class="stat-link">Gerenciar</a>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_products; ?></h3>
                        <p>Total de Produtos</p>
                        <span class="stat-change positive">+5 novos</span>
                    </div>
                    <a href="admin_products.php" class="stat-link">Gerenciar</a>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_orders; ?></h3>
                        <p>Total de Pedidos</p>
                        <span class="stat-change positive">+8% este mês</span>
                    </div>
                    <a href="admin_orders.php" class="stat-link">Gerenciar</a>
                </div>

                <div class="stat-card alert">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $pending_orders; ?></h3>
                        <p>Pedidos Pendentes</p>
                        <span class="stat-change negative">Requer atenção</span>
                    </div>
                    <a href="admin_orders.php?status_filter=pending" class="stat-link">Ver Pendentes</a>
                </div>
            </div>

            <div class="dashboard-charts">
                <div class="chart-container">
                    <h3>Status dos Pedidos</h3>
                    <div class="chart-placeholder">
                        <div class="chart-bar">
                            <div class="bar pending" style="height: <?php echo $pending_orders > 0 ? min(($pending_orders / max($total_orders, 1)) * 100, 100) : 0; ?>%"></div>
                            <span>Pendente</span>
                        </div>
                        <div class="chart-bar">
                            <div class="bar processing" style="height: 30%"></div>
                            <span>Processando</span>
                        </div>
                        <div class="chart-bar">
                            <div class="bar shipped" style="height: 45%"></div>
                            <span>Enviado</span>
                        </div>
                        <div class="chart-bar">
                            <div class="bar delivered" style="height: 20%"></div>
                            <span>Entregue</span>
                        </div>
                    </div>
                </div>

                <div class="recent-activity">
                    <h3>Atividades Recentes</h3>
                    <div class="activity-list">
                        <div class="activity-item">
                            <i class="fas fa-user-plus"></i>
                            <div class="activity-content">
                                <p>Novo usuário registrado</p>
                                <small>2 horas atrás</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <i class="fas fa-shopping-cart"></i>
                            <div class="activity-content">
                                <p>Novo pedido realizado</p>
                                <small>4 horas atrás</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <i class="fas fa-box"></i>
                            <div class="activity-content">
                                <p>Produto adicionado ao catálogo</p>
                                <small>1 dia atrás</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="quick-actions">
                <h3>Ações Rápidas</h3>
                <div class="action-buttons">
                    <a href="admin_users.php" class="quick-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Adicionar Usuário</span>
                    </a>
                    <a href="admin_products.php" class="quick-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Adicionar Produto</span>
                    </a>
                    <a href="admin_orders.php" class="quick-btn">
                        <i class="fas fa-list"></i>
                        <span>Ver Todos os Pedidos</span>
                    </a>
                    <a href="view_products.php" class="quick-btn">
                        <i class="fas fa-eye"></i>
                        <span>Visualizar Loja</span>
                    </a>
                </div>
            </div>
        </section>
    </div>

    <?php include 'componentes/footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>

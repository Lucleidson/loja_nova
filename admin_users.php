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

// Handle add user
if (isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    try {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password, $role]);
        $message[] = 'Usuário adicionado com sucesso!';
    } catch (PDOException $e) {
        $message[] = 'Erro ao adicionar usuário: ' . $e->getMessage();
    }
}

// Handle edit user
if (isset($_POST['edit_user'])) {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    try {
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
        $stmt->execute([$name, $email, $role, $user_id]);
        $message[] = 'Usuário atualizado com sucesso!';
    } catch (PDOException $e) {
        $message[] = 'Erro ao atualizar usuário: ' . $e->getMessage();
    }
}

// Handle delete user
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_id]);
        $message[] = 'Usuário deletado com sucesso!';
    } catch (PDOException $e) {
        $message[] = 'Erro ao deletar usuário: ' . $e->getMessage();
    }
}

// Fetch users
try {
    $stmt = $conn->prepare("SELECT id, name, email, role FROM users ORDER BY id DESC");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar usuários: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gerenciar Usuários - Administração</title>
</head>
<body>
    <?php include 'componentes/header.php'; ?>

    <div class="main">
        <div class="banner">
            <h1>Gerenciar Usuários</h1>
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

                <section class="admin-users">
            <div class="add-user">
                <h2>Adicionar Novo Usuário</h2>
                <form action="" method="post">
                    <input type="text" name="name" placeholder="Nome completo" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Senha" required>
                    <select name="role" required>
                        <option value="user">Usuário</option>
                        <option value="admin">Administrador</option>
                    </select>
                    <button type="submit" name="add_user" class="btn">Adicionar Usuário</button>
                </form>
            </div>

            <div class="users-list">
                <h2>Lista de Usuários</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td><?= $user['name'] ?></td>
                                    <td><?= $user['email'] ?></td>
                                    <td><?= $user['role'] ?></td>
                                    <td>
                                        <button class="btn edit-btn" onclick="openEditModal(<?= $user['id'] ?>, '<?= $user['name'] ?>', '<?= $user['email'] ?>', '<?= $user['role'] ?>')">Editar</button>
                                        <a href="?delete=<?= $user['id'] ?>" class="btn delete-btn" onclick="return confirm('Tem certeza que deseja deletar este usuário?')">Deletar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">Nenhum usuário encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
                </section>

                <!-- Modal de Edição -->
                <div id="editModal" class="modal">
                    <div class="modal-content">
                        <span class="close" onclick="closeEditModal()">&times;</span>
                        <h2>Editar Usuário</h2>
                        <form action="" method="post">
                            <input type="hidden" name="user_id" id="edit_user_id">
                            <input type="text" name="name" id="edit_name" placeholder="Nome completo" required>
                            <input type="email" name="email" id="edit_email" placeholder="Email" required>
                            <select name="role" id="edit_role" required>
                                <option value="user">Usuário</option>
                                <option value="admin">Administrador</option>
                            </select>
                            <button type="submit" name="edit_user" class="btn">Atualizar Usuário</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'componentes/footer.php'; ?>
    <script src="script.js"></script>
    <script>
        function openEditModal(id, name, email, role) {
            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;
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

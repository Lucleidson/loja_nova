<?php
    session_start();
    if (file_exists('componentes/connection.php')) {
        include 'componentes/connection.php';
    } else {
        die('Erro: Arquivo connection.php não encontrado.');
    }
    
    if (isset($_SESSION['user_id'])) {
        header('location:home.php');
        exit();
    }

    if (isset($_POST['send'])) {
        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message[] = 'Email inválido!';
        } else {
            $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
            $select_user->execute([$email]);
            $row = $select_user->fetch(PDO::FETCH_ASSOC);

            if ($select_user->rowCount() > 0) {
                if (password_verify($password, $row['password'])) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['user_name'] = !empty($row['name']) && $row['name'] !== '0' ? $row['name'] : substr($row['email'], 0, strpos($row['email'], '@'));
                    $_SESSION['user_email'] = $row['email'];
                    $_SESSION['user_role'] = $row['role'];
                    if ($row['role'] == 'admin') {
                        header('location:admin.php');
                    } else {
                        header('location:home.php');
                    }
                    exit();
                } else {
                    $message[] = 'Senha incorreta!';
                }
            } else {
                $message[] = 'Email não encontrado!';
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>BTS - Login</title>
</head>
<body>
        <?php if(!empty($message)): ?>
            <div class="message">
                <?php foreach($message as $msg): ?>
                    <p><?= $msg ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <section class="form-container">
            <div class="title">
                <h1>Faça login</h1>
                <p>Entre na sua conta para acessar a loja BTS!</p>
            </div>
            <form action="" method="post">
                <div class="input-field">
                    <p>Seu email <sup>*</sup></p>
                    <input type="email" name="email" required placeholder="Digite seu email" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                </div>
                <div class="input-field">
                    <p>Sua senha<sup>*</sup></p>
                    <input type="password" name="password" required placeholder="Digite sua senha" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                </div>
                <button type="submit" name="send" class="btn">Entrar</button>
                <p>Não tem uma conta? <a href="register.php">Registre-se agora</a></p>
            </form>
        </section>
    
</body>
</html>

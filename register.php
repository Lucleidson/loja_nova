<?php
    session_start();
    if (file_exists('componentes/connection.php')) {
        include 'componentes/connection.php';
    } else {
        die('Erro: Arquivo connection.php não encontrado.');
    }
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        $user_id = '';
    }

    if (isset($_POST['send'])) {
        $id = unique_id();
        $name = trim($_POST['name']);
        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $cpassword = $_POST['cpassword'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message[] = 'Email inválido!';
        } elseif (empty($name)) {
            $message[] = 'Nome é obrigatório!';
        } else {
            $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
            $select_user->execute([$email]);
            $row = $select_user->fetch(PDO::FETCH_ASSOC);

            if ($select_user->rowCount() > 0) {
                $message[] = 'Email já cadastrado!';
                } else {
                if ($_POST['password'] != $cpassword) {
                    $message[] = 'As senhas não coincidem!';
                    } else {
                    try {
                        $insert_user = $conn->prepare("INSERT INTO `users`(id, name, email, password) VALUES(?,?,?,?)");
                        $insert_user->execute([$id, $name, $email, $password]);
                        $_SESSION['user_id'] = $id;
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_email'] = $email;
                        header('location:home.php');
                        exit();
                    } catch (PDOException $e) {
                        $message[] = 'Erro no registro: ' . $e->getMessage();
                    }
                }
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
    <title>Bts - regista agora</title>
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
                <h1>Regista  agora</h1>
                <p>Registre-se e fique por dentro de tudo sobre o BTS!</p>
            </div>
            <form action="" method="post">
                <div class="input-field">
                    <p>Seu nome <sup>*</sup></p>
                    <input type="text" name="name" required placeholder="Digite seu nome" maxlength="50">
                </div>
                <div class="input-field">
                    <p>Seu email <sup>*</sup></p>
                    <input type="email" name="email" required placeholder="Digite seu email" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                </div>
                <div class="input-field">
                    <p>Sua senha<sup>*</sup></p>
                    <input type="password" name="password" required placeholder="Digite sua senha" maxlength="50"  oninput="this.value = this.value.replace(/\s/g, '')">
                </div>
                <div class="input-field">
                    <p>Comfirme sua senha<sup>*</sup></p>
                    <input type="password" name="cpassword" required placeholder="Digite sua senha" maxlength="50"  oninput="this.value = this.value.replace(/\s/g, '')">
                </div>
                 <button type="submit" name="send" class="btn">Regista</button>
                <p>Já tem uma conta? <a href="login.php">Login agora</a></p>
            </form>
        </section>
    
</body>
</html>
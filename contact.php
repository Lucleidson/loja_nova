<?php

session_start();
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
    <?php
    if (file_exists('componentes/header.php')) {
        include 'componentes/header.php';
    } else {
        echo '<div class="message error">Erro: Arquivo header.php não encontrado.</div>';
    }
    ?>
    <div class="main">

        <div class="banner">
            <h1>Contacto</h1>
        </div>
        <div class="title2">
            <a href="home.php">Home</a><span>Contacto</span>
        </div>
        <section class="services">
            <div class="title">
                <img src="img/music4.jpg" alt="" class="logo">
                <h1>poquê que nos escolheu?</h1>
                <p>Um fundo branco minimalista que é quebrado por pinceladas explosivas de cores fluorescentes (rosa, azul, amarelo, verde). Cada cor representa uma emoção, transmitindo energia e juventude.</p>
            </div>
            <div class="box-container">
                <div class="box">
                    <img src="img/many.jpg" alt="">
                    <div class="detail">
                        <h3>Grandes Econimias</h3>
                        <p>Economize em cada compra</p>
                    </div>
                </div>
                 <div class="box">
                    <img src="img/sms.png" alt="">
                    <div class="detail">
                        <h3>Apoio</h3>
                        <p>Suporte Individual</p>
                    </div>
                </div>
                 <div class="box">
                    <img src="img/caixa.webp" alt="">
                    <div class="detail">
                        <h3>Vouchers</h3>
                        <p>Vouchers em todos os festivais</p>
                    </div>
                </div>
                 <div class="box">
                    <img src="img/car.jpeg" alt="">
                    <div class="detail">
                        <h3>Entrega mundial</h3>
                        <p>Dropship em todo o mundo</p>
                    </div>
                </div>
            </div>
        </section>
      
        <section class="contact">
            <div class="title">
                <h1>Contacto-nos</h1>
                <p>Preencha o formulário abaixo para entrar em contato conosco</p>
            </div> 
            <div class="form-container">
            <form action="" method="post">
                <p>Nome <sup>*</sup></p>
                <input type="text" name="name" placeholder="Digite o seu nome" required>
                <p>Email <sup>*</sup></p>
                <input type="email" name="email" placeholder="Digite o seu email" required>
                <p>Seu número<sup>*</sup></p>
                <input type="text" name="number" placeholder="Digite seu número" required>
                <p>Mensagem <sup>*</sup></p>
                <textarea name="message" placeholder="Digite sua mensagem" required></textarea>
                <button type="submit" name="send" class="btn">Enviar</button>
            </form>
        </section>
    </div>  
       <div class="address">
                <div class="title">
                    <h1>Detalhes de contacto</h1>
                    <p>Para mais informações, não hesite em contactar-nos:</p>
                </div>
                <div class="box-container">
                    <div class="box">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <h4>Endereço</h4>
                        <p>Rua das Flores, 123</p>
                    </div>
                    <div class="box">
                        <i class="fas fa-phone"></i>
                        <h4>Telefone</h4>
                        <p>+351 912345678</p>
                    </div>
                    <div class="box">
                        <i class="fas fa-envelope"></i>
                        <h4>Email</h4>
                        <p>apoiokpop@gmail.com</p>
                    </div>
                </div>
            </div>  
    <?php  
    if (file_exists('componentes/footer.php')) {
    include 'componentes/footer.php';    
    } else {
        echo '<div class="message error">Erro: Arquivo footer.php não encontrado.</div>';
    }
    ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
    <?php
    if (file_exists('componentes/alert.php')) {
        include 'componentes/alert.php';
    } else {
        echo '<div class="message error">Erro: Arquivo alert.php não encontrado.</div>';
    }
    ?>
</body>
</html>
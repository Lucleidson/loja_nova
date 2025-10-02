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
            <h1>Sobre nós</h1>
        </div>
        <div class="title2">
            <a href="home.php">Home</a><span>Sobre</span>
        </div>
        <div class="about-category">
            <div class="box">
                <img src="img/brinde.webp" alt="brinda">
                <div class="detail">
                    <span>Boas Energias</span>
                    <h1>Obrigado</h1>
                    <a href="view_products.php" class="btn">Compra Agora</a>
                </div>
            </div>
              <div class="box">
                <img src="img/bolsa.jpg" alt="bolsa bts">
                <div class="detail">
                    <span>Brevemente</span>
                    <h1>No Stock</h1>
                    <a href="view_products.php" class="btn">Compra Agora</a>
                </div>
            </div>
             <div class="box">
                <img src="img/luz12.webp" alt="led bts">
                <div class="detail">
                    <span>Ideias</span>
                    <h1>Guia</h1>
                    <a href="view_products.php" class="btn">Compra Agora</a>
                </div>
            </div>
              <div class="box">
                <img src="img/caneca magica.webp" alt="magica bts">
                <div class="detail">
                    <span>Diferença</span>
                    <h1>Caneca Mágica</h1>
                    <a href="view_products.php" class="btn">Compra Agora</a>
                </div>
            </div>
        </div>
        <section class="services">
            <div class="title">
                <img src="img/music4.jpg" alt="" class="logo">
                <h1>Porquê que nos escolheu?</h1>
                <p>Um fundo branco minimalista que é quebrado por pinceladas explosivas de cores fluorescentes (rosa, azul, amarelo, verde). Cada cor representa uma emoção, transmitindo energia e juventude.</p>
            </div>
            <div class="box-container">
                <div class="box">
                    <img src="img/many.jpg" alt="">
                    <div class="detail">
                        <h3>Grandes Economias</h3>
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
        <div class="about">
            <div class="row">
                <div class="img-box">
                    <img src="img/music5.jpg" alt="">
                </div>
                <div class="detail">
                    <h1>Visite nosso site!</h1>
                    <p>Uma cena surreal, com os integrantes em silhueta contra um céu noturno iluminado por constelações em forma de notas musicais.
                    Tons de roxo, azul e rosa neon se misturam como uma galáxia em movimento.</p>
                    <a href="view_products.php" class="btn">Compra Agora</a>
                </div>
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
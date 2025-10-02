<?php

// Inicia a sessão para gerenciar dados do usuário, como carrinho de compras e informações de login
session_start();

// Inclui o arquivo de conexão com o banco de dados
// Verifica se o arquivo existe antes de incluir para evitar erros
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    echo '<div class="message error">Erro: Arquivo connection.php não encontrado.</div>';
}

// Verifica se o usuário está logado e define o ID do usuário
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

// Se o botão de logout foi pressionado, destrói a sessão e redireciona para a página de login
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
        <!-- Seção principal da página inicial com slider de imagens -->
        <section class="home-section">
            <!-- Slider com slides promocionais -->
            <div class="slider">
                <div class="slider__slider slide1">
                    <div class="overlay"></div>
                    <div class="slide-detail">
                        <h1>Seja bem-vindo</h1>
                        <p>Os produtos ao seu dispor!</p>
                        <a href="view_products.php" class="btn">Loja</a>
                    </div>
                    <div class="hero-dec-top"></div>
                    <div class="hero-dec-bottom"></div>
                </div>
                <div class="slider__slider slide2">
                    <div class="overlay"></div>
                    <div class="slide-detail">
                        <h1>Bem-vindo</h1>
                        <p>Do palco para ti</p>
                        <a href="view_products.php" class="btn">Loja</a>
                    </div>
                    <div class="hero-dec-top"></div>
                    <div class="hero-dec-bottom"></div>
                </div>
                <div class="slider__slider slide3">
                    <div class="overlay"></div>
                    <div class="slide-detail">
                        <h1>Bem-vindo</h1>
                        <p>Descobre a coleção BTS que te representa</p>
                        <a href="view_products.php" class="btn">Loja</a>
                    </div>
                    <div class="hero-dec-top"></div>
                    <div class="hero-dec-bottom"></div>
                </div>
                <div class="slider__slider slide4">
                    <div class="overlay"></div>
                    <div class="slide-detail">
                        <h1>Bem-vindo</h1>
                        <p>Moda e acessórios que vibram com música</p>
                        <a href="view_products.php" class="btn">Loja</a>
                    </div>
                    <div class="hero-dec-top"></div>
                    <div class="hero-dec-bottom"></div>
                </div>
                <div class="slider__slider slide5">
                    <div class="overlay"></div>
                    <div class="slide-detail">
                        <h1>Bem-vindo</h1>
                        <p>Compra a tua peça favorita e compartilhe com seus amigos</p>
                        <a href="view_products.php" class="btn">Loja</a>
                    </div>
                    <div class="hero-dec-top"></div>
                    <div class="hero-dec-bottom"></div>
                </div>
                <div class="left-arrow"><i class="fa-solid fa-arrow-left"></i></div>
                <div class="right-arrow"><i class="fa-solid fa-arrow-right"></i></div>
            </div>
            <!--home slider--->
        </section>
        <!-- Seção com miniaturas de produtos ou destaques -->
        <section class="thumb">
            <div class="box-container">
                <div class="box">
                    <img src="img/disco1.webp" alt="album bts">
                    <h3>JUNGKOOK (BTS) - GOLDEN (LP)</h3>
                    <p>Envelope para conteúdo com conjunto de fotos e cartões postais</p>
                    <i class="fa-solid fa-circle-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="img/album2.webp" alt="copo bts">
                    <h3>BTS [PROOF] Álbum EDIÇÃO DE COLECIONADOR</h3>
                    <p>Contém fotos, CDs e livros</p>
                    <i class="fa-solid fa-circle-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="img/album3.webp" alt="luz bts">
                    <h3>BTS - Álbum [Butter]</h3>
                    <p> Encomende o novo álbum agora mesmo, incluindo o brinde do WeVerse</p>
                    <i class="fa-solid fa-circle-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="img/album4.webp" alt="seven bts">
                    <h3>BTS - MAPA DA ALMA: 7</h3>
                    <p>Álbum de estúdio dos superstars coreanos do K-pop BTS e foi lançado em fevereiro de 2020</p>
                    <i class="fa-solid fa-circle-chevron-right"></i>
                </div>     
            </div>
        </section>
        <section class="container">
            <div class="box-container">
                    <div class="box">
                        <img src="img/music6.jpg" alt="fa1">
                    </div>
                    <div class="box">
                        <img src="img/sub1.jpg" alt="fa2">
                        <span>Melhor Banda</span>
                        <h1>Economize até 50%</h1>
                        <p>Um portal brilhante se abre no meio de um espaço abstrato, como se o grupo estivesse convidando os fãs para entrar em um novo universo sonoro</p>
                    </div>
                </div>
            </section>
        <section class="shop-category">
            <div class="box-container">
                <div class="box">
                    <img src="img/luz led.webp" alt="">
                    <div class="detail">
                        <span>Grandes Ofertas</span>
                        <h1>Desconto de 20%</h1>
                         <a href="view_products.php" class="btn">Comprar agora</a>
                    </div>
                </div>
                <div class="box">
                    <img src="img/luz4.webp" alt="">
                    <div class="detail">
                        <span>Novo produto</span>
                        <h1>Experimente</h1>
                         <a href="view_products.php" class="btn">Comprar agora</a>
                    </div>
                </div>
            </div>
        </section>
        <section class="services">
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
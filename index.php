<?php
session_start();
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>E-Commerce</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>


    <header>
        <div class="logo">e-commerce</div>
        <nav>
            <a href="index.php">home</a>
            <a href="produk.php">produk</a>
            <a href="login.php">login</a>
            <a href="register.php">register</a>
            <a href="logout.php">logout</a>
            <a href="cart.php">🛒</a>

    </header>

    <div class="categories">
        <h2>produk terbaru</h2>
    </div>


    <div class="products">
        <div class="product-card">
            <img src="img/kaos.webp" alt="kaos">
            <h3>kaos</h3>
            <p>Rp 200.000</p>
            <button>Beli</button>
        </div>

        <div class="product-card">  
            <img src="img/jaket.jpg" alt="jaket">
            <h3>jaket</h3>
            <p>Rp 130.000</p>
            <button>Beli</button>
        </div>

        <div class="product-card">
            <img src="/img/celana.jpg_.webp" alt="celana">
            <h3>celana</h3>
            <p>Rp 500.000</p>
            <button>Beli</button>
        </div>
    </div>


    <!-- <footer>
        <p>-</p>
        <p>©-</p>
    </footer> -->

</body>

</html>
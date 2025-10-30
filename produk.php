    <?php
    session_start();
    include 'db_connect.php';
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>


        <header>
            <div class="logo">e-commerce</div>
            <nav>
                <a href="index.php">Home</a>
                <a href="cart.php">🛒</a>

            </nav>
        </header>

        <div class="products">
            <div class="product-card">
                <img src="img/kaos.webp" alt="kaos">
                <h3>kaos</h3>
                <p>Rp 150.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="kaos">
                    <input type="hidden" name="harga" value="150000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/jaket.jpg" alt="jaket">
                <h3>jaket</h3>
                <p>Rp 75.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="jaket">
                    <input type="hidden" name="harga" value="75000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/celana.jpg_.webp" alt="celana">
                <h3>celana</h3>
                <p>Rp 250.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="celana">
                    <input type="hidden" name="harga" value="250000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>
        </div>

        <div class="products">
            <div class="product-card">
                <img src="img/topi.jpg" alt="topi">
                <h3>topi</h3>
                <p>Rp 150.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="topi">
                    <input type="hidden" name="harga" value="150000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/kacamata.jpeg" alt="kacamata">
                <h3>kacamata</h3>
                <p>Rp 75.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="kacamata">
                    <input type="hidden" name="harga" value="75000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/sabuk.webp" alt="sabuk">
                <h3>sabuk</h3>
                <p>Rp 250.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="sabuk">
                    <input type="hidden" name="harga" value="250000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>
        </div>


        <div class="products">
            <div class="product-card">
                <img src="img/kaos kaki.jpg" alt="kaos kaki">
                <h3>kaos kaki</h3>
                <p>Rp 150.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="kaos kaki">
                    <input type="hidden" name="harga" value="150000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/helm.webp" alt="helm">
                <h3>helm</h3>
                <p>Rp 75.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="helm">
                    <input type="hidden" name="harga" value="75000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/jam tangan.jpg" alt="jam tangan">
                <h3>jam tangan</h3>
                <p>Rp 250.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="jam tangan">
                    <input type="hidden" name="harga" value="250000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>
        </div>

        <div class="products">
            <div class="product-card">
                <img src="img/cincin.avif" alt="cincin">
                <h3>cincin</h3>
                <p>Rp 150.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="cincin">
                    <input type="hidden" name="harga" value="150000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/gelang.jpg" alt="gelang">
                <h3>gelang</h3>
                <p>Rp 75.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value=gelang">
                    <input type="hidden" name="harga" value="75000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>

            <div class="product-card">
                <img src="img/parfum.avif" alt="parfum">
                <h3>parfum</h3>
                <p>Rp 250.000.00</p>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="nama" value="parfum">
                    <input type="hidden" name="harga" value="250000">
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </form>
                <button>Beli</button>
            </div>
        </div>

        </div>
        </div>


    </body>

    </html>
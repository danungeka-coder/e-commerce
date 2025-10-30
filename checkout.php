<?php
session_start();
include 'db_connect.php';

// Ambil data keranjang
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;
foreach ($cart as $item) {
    $total += $item['harga'] * $item['qty'];
}

// Proses checkout
if (isset($_POST['checkout'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    // Simpan ke database jika ingin, atau tampilkan pesan sukses
    // Kosongkan keranjang
    $_SESSION['cart'] = array();
    $pesan = "Checkout berhasil! Terima kasih, $nama.";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style_checkout.css">
</head>

<body>
    <h2>Checkout</h2>
    <?php if (!empty($cart)): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach ($cart as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama']) ?></td>
                    <td>Rp<?= number_format($item['harga']) ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>Rp<?= number_format($item['harga'] * $item['qty']) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong>Rp<?= number_format($total) ?></strong></td>
            </tr>
        </table>
        <br>
        <form method="post">
            <label>Nama:</label><br>
            <input type="text" name="nama" required><br>
            <label>Alamat:</label><br>
            <textarea name="alamat" required></textarea><br>
            <label>Telepon:</label><br>
            <input type="text" name="telepon" required><br><br>
            <button type="submit" name="checkout">Konfirmasi Checkout</button>
        </form>
    <?php else: ?>
        <p>keranjang kosong. <a href="index.php">silahkan belanja dahulu.</a></p>
    <?php endif; ?>
    <?php if (isset($pesan)): ?>
        <p style="color:green;"><strong><?= htmlspecialchars($pesan) ?></strong></p>
    <?php endif; ?>
</body>

</html>
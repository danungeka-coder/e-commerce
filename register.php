<?php
require 'db_connect.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil dan trim input
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Validasi input tidak boleh kosong
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua kolom harus diisi.';
    }
    // Validasi password minimal 6 karakter
    elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        // Hash password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Cek apakah username atau email sudah digunakan
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Username atau email sudah digunakan!';
        } else {
            // Insert user baru
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $password_hash);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = 'Registrasi gagal, silakan coba lagi!';
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar</title>
    <link rel="stylesheet" href="style_register.css">
</head>

<body>
    <div class="register-container">
        <h2>Form Registrasi</h2>
        <form method="post" action="">
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Daftar</button>
        </form>
        <a href="login.php">Sudah punya akun? Login</a>
    </div>
</body>

</html>

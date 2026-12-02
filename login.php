<?php
session_start();

$conn = new mysqli("localhost", "root", "", "stok_barang");

if ($conn->connect_error) {
    die("Koneksi database gagal.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, nama, username, password_hash, role
         FROM users
         WHERE username = ? AND status = 'aktif'"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nama"] = $user["nama"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            header("Location: index.php");
            exit;
        }
    }

    $error = "Username atau password salah.";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Stockify</title>
</head>
<body>
    <h2>Login Stockify</h2>

    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>

    <form method="POST">
        <p>Username</p>
        <input type="text" name="username" required>

        <p>Password</p>
        <input type="password" name="password" required>

        <br><br>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>
<?php
session_start();
include 'db_config.php';
$message = '';

// Jika sudah login, langsung arahkan ke admin panel
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: admin_panel.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password_input = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Verifikasi password yang di-hash
        if (password_verify($password_input, $row['password'])) {
            // Password benar, mulai session
            session_start();
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $row['username'];
            
            header("location: admin_panel.php"); // Arahkan ke backend
            exit;
        } else {
            $message = "Password yang Anda masukkan salah.";
        }
    } else {
        $message = "Username tidak ditemukan.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 500px; margin-top: 100px;">
        [cite_start]<h2>Login Admin [cite: 45]</h2>
        
        <?php if(!empty($message)): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form action="login.php" method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Login</button>
        </form>
        <p class="mt-3">Belum punya akun? <a href="signup.php">Daftar di sini</a>.</p>
        <p><a href="index.php">Kembali ke Home</a></p>
    </div>
</body>
</html>
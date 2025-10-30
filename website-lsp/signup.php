<?php
include 'db_config.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    // Best practice: Selalu hash password Anda!
    $password = password_hash($conn->real_escape_string($_POST['password']), PASSWORD_DEFAULT);

    $sql_check = "SELECT id FROM users WHERE username = '$username'";
    $result_check = $conn->query($sql_check);
    
    if ($result_check->num_rows > 0) {
        $message = "Username sudah terdaftar. Silakan gunakan username lain.";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if ($conn->query($sql) === TRUE) {
            $message = "Akun baru berhasil dibuat! Silakan <a href='login.php'>Login</a>.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 500px; margin-top: 100px;">
        [cite_start]<h2>Sign Up [cite: 45]</h2>
        <p>Buat akun admin baru.</p>
        
        <?php if(!empty($message)): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form action="signup.php" method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Daftar</button>
        </form>
        <p class="mt-3">Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
        <p><a href="index.php">Kembali ke Home</a></p>
    </div>
</body>
</html>
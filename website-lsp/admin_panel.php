<?php
session_start();
include 'db_config.php';

// Proteksi halaman: jika belum login, tendang ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$message = '';
// Logika untuk upload artikel baru
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    
    $sql = "INSERT INTO articles (title, content) VALUES ('$title', '$content')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Artikel baru berhasil di-upload!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <div>
                <a href="index.php" class="btn btn-outline-info">Lihat Website</a>
                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>Selamat Datang di Backend, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        [cite_start]<p>Ini adalah halaman untuk meng-upload informasi (Artikel) sesuai permintaan. [cite: 29]</p>
        
        <?php if(!empty($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                Upload Artikel Baru
            </div>
            <div class="card-body">
                <form action="admin_panel.php" method="post">
                    <div class="mb-3">
                        <label class="form-label">Judul Artikel</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten Artikel</label>
                        <textarea name="content" class="form-control" rows="10" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
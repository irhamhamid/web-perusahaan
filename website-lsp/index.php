<?php
session_start();
include 'db_config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IyamNet</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <table class="main-table">

        <tr>
            <td class="logo-cell">
                <img src="assets/logo.png" alt="Logo Perusahaan" style="width: 100px;">
            </td>
            <td class="company-name-cell">
                IyamNet
            </td>
        </tr>

        <tr>
            <td class="sidebar-cell">
                
                <h3><a href="#home">Home</a></h3>
                <hr>

                <h3>Artikel</h3>
                <ul>
                    <?php
                    $result_sidebar = $conn->query("SELECT id, title FROM articles ORDER BY created_at DESC LIMIT 5");
                    if ($result_sidebar->num_rows > 0) {
                        while($row = $result_sidebar->fetch_assoc()) {
                            echo '<li><a href="#artikel-'.$row['id'].'">' . htmlspecialchars($row['title']) . '</a></li>';
                        }
                    } else {
                        echo '<li>Belum ada artikel</li>';
                    }
                    ?>
                </ul>
                <br>
                <p><a href="#event">Event</a></p>
                <p><a href="#gallery">Galery Foto</a></p>
                <p><a href="#klien">Klien kami</a></p>
                <hr>

                <h3>Login</h3>
                <?php if (isset($_SESSION['loggedin'])): ?>
                    <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
                    <p><a href="admin_panel.php"><strong>Admin Panel</strong></a></p>
                    <p><a href="logout.php">Sign Out (Logout)</a></p>
                <?php else: ?>
                    <p><a href="login.php">Sign in</a></p>
                    <p><a href="signup.php">Sign up</a></p>
                <?php endif; ?>

            </td>

            <td class="main-content-cell">
                
                <div class="top-nav">
                    <a href="#profile">Profile</a> |
                    <a href="#visimisi">Visi dan</a> |
                    <a href="#produk">Produk kami</a> |
                    <a href="#kontak">Kontak</a> |
                    <a href="#about"><strong>About us</strong></a>
                </div>

                <section id="home" class="content-section">
                    <h2>Selamat Datang di IyamNet</h2>
                    <p>Solusi terbaik patah hati.</p>
                </section>
                
                <section id="about" class="content-section">
                    <h2>About Us / Tentang Kami</h2>
                    <p>Rahasia...</p>
                </section>
                
                <section id="visimisi" class="content-section">
                    <h2>Visi & Misi</h2>
                    <p>Visi Misi Foya Foya</p>
                </section>

                <section id="profile" class="content-section">
                    <h2>Profile & Kelebihan Perusahaan</h2>
                    <p>Kelebihan Perusahaan Yaitu Owner Tampan...</p>
                </section>
                
                <section id="produk" class="content-section">
                    <h2>Produk / Jasa Kami</h2>
                    <p>Lalapan Lamongan 3R</p>
                </section>
                
                <section id="gallery" class="content-section">
                    <h2>Gallery Foto</h2>
                    <p>Isi dengan galeri foto kegiatan...</p>
                </section>
                
                <section id="klien" class="content-section">
                    <h2>Klien Kami</h2>
                    <p>Isi dengan daftar klien perusahaan...</p>
                </section>
                
                <section id="event" class="content-section">
                    <h2>Event Perusahaan</h2>
                    <p>Isi dengan event perusahaan...</p>
                </section>
                
                <section id="kontak" class="content-section">
                    <h2>Kontak Kami</h2>
                    <p>Isi dengan alamat, no telp, email, dll...</p>
                </section>

                <hr>
                
                <section id="artikel" class="content-section">
                    <h2>Artikel Lengkap</h2>
                    <?php
                    $result_artikel = $conn->query("SELECT * FROM articles ORDER BY created_at DESC");
                    if ($result_artikel->num_rows > 0) {
                        while($row = $result_artikel->fetch_assoc()) {
                            echo '<div class="artikel-item" id="artikel-'.$row['id'].'">';
                            echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
                            echo '<p>' . nl2br(htmlspecialchars($row['content'])) . '</p>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p>Belum ada artikel yang dipublikasikan.</p>';
                    }
                    ?>
                </section>

            </td>
        </tr>

        <tr>
            <td>
                &nbsp;
            </td>
            <td class="footer-cell">
                Design by : (NAMA ANDA)
            </td>
        </tr>

    </table>

<?php
$conn->close();
?>
</body>
</html>
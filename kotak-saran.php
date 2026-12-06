<?php

include 'config.php';
// Proses form
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = $koneksi->real_escape_string($_POST["nama"]);
    $email = $koneksi->real_escape_string($_POST["email"]);
    $saran = $koneksi->real_escape_string($_POST["saran"]);

    $sql = "INSERT INTO kotak_saran (nama, email, saran, tanggal) VALUES ('$nama', '$email', '$saran', NOW())";
    if ($koneksi->query($sql)) {
        $pesan = "Saran berhasil dikirim! 🎉";
    } else {
        $pesan = "Gagal menyimpan saran: " . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head.php'; ?>

<body>

<?php include 'navbar.php'; ?>
<main>


<div class="container">
<section class="card" data-aos="fade-down">
<h2 class="section-title">Kotak Saran</h2>
    
    <?php if (!empty($pesan)): ?>
        <p class="msg"><?= $pesan ?></p>
    <?php endif; ?>

    <form method="POST" onsubmit="return validateForm();">
        <input type="text" name="nama" id="nama" placeholder="Nama Anda" required>
        <input type="email" name="email" id="email" placeholder="Email" required>
        <textarea name="saran" id="saran" placeholder="Tulis saran Anda..." required></textarea>
        <button class="button-saran" type="submit">Kirim Saran</button>
    </form>
</section>

<section class="card" data-aos="fade-down">
<h2 class="section-title">Daftar Saran</h2>
        <?php
        $result = $koneksi->query("SELECT * FROM kotak_saran ORDER BY tanggal DESC");
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <div class="saran-card">
                <strong><?= htmlspecialchars($row["nama"]) ?></strong>
                <small><?= htmlspecialchars($row["email"]) ?> - <?= $row["tanggal"] ?></small>
                <p><?= nl2br(htmlspecialchars($row["saran"])) ?></p>
            </div>
        <?php
            endwhile;
        else:
            echo "<p>Belum ada saran yang masuk.</p>";
        endif;
        ?>
    </div>
    </section>
</div>
</main>

<a href="login.php" class="floating-login-btn" aria-label="Login Admin" title="Login Admin">Login</a>

<script>
    function validateForm() {
        const nama = document.getElementById("nama").value.trim();
        const email = document.getElementById("email").value.trim();
        const saran = document.getElementById("saran").value.trim();
        if (!nama || !email || !saran) {
            alert("Semua kolom harus diisi!");
            return false;
        }
        return true;
    }
</script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php'; ?>


</body>
</html>

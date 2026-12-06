<?php
session_start();
include 'config.php';

// Ambil data perangkat desa dari database
$query_pd = mysqli_query($koneksi, "SELECT * FROM perangkat_desa ORDER BY id ASC");
$list_perangkat = [];
while ($row = mysqli_fetch_assoc($query_pd)) {
  $list_perangkat[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head.php'; ?>
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
  :root {
    --primary-blue: #3b82f6;
    --text-dark: #1e293b;
    --text-gray: #64748b;
    --bg-light: #f8fafc;
    /* Sesuaikan tinggi navbar Anda di sini, rata-rata 80px */
    --navbar-height: 80px;
  }

  body {
    background-color: var(--bg-light);
    font-family: 'Inter', sans-serif;
    margin: 0;
  }

  /* PERBAIKAN: Gunakan padding-top agar konten tidak tertutup navbar fixed/sticky */
  .container-profile {
    max-width: 800px;
    margin: 0 auto;
    padding: calc(var(--navbar-height) + 50px) 20px 80px 20px;
    min-height: 100vh;
  }

  .header-section {
    text-align: center;
    margin-bottom: 50px;
  }

  .header-section h2 {
    font-weight: 800;
    font-size: 2.5rem;
    color: var(--text-dark);
    margin-bottom: 10px;
  }

  .perangkat-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
  }

  .card-member {
    background: white;
    padding: 25px 40px;
    border-radius: 25px;
    display: flex;
    align-items: center;
    gap: 35px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid #f1f5f9;
  }

  .card-member:hover {
    transform: translateX(15px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.1);
    border-color: var(--primary-blue);
  }

  .photo-wrapper {
    flex-shrink: 0;
    width: 110px;
    height: 110px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid var(--primary-blue);
    padding: 3px;
    background: white;
  }

  .photo-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
  }

  .member-details {
    flex-grow: 1;
  }

  .member-details h3 {
    font-size: 1.5rem;
    color: var(--text-dark);
    margin: 0;
    font-weight: 700;
  }

  .member-details p {
    color: var(--primary-blue);
    font-weight: 700;
    letter-spacing: 1px;
    margin-top: 5px;
    font-size: 0.85rem;
    text-transform: uppercase;
  }

  .modal-custom {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.7);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    backdrop-filter: blur(8px);
  }

  .modal-custom.active {
    display: flex;
  }

  .modal-box {
    background: white;
    padding: 40px;
    border-radius: 30px;
    width: 90%;
    max-width: 550px;
    position: relative;
    animation: slideUp 0.4s ease;
  }

  @keyframes slideUp {
    from {
      transform: translateY(30px);
      opacity: 0;
    }

    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  @media (max-width: 600px) {
    .card-member {
      flex-direction: column;
      text-align: center;
      padding: 30px;
    }

    .card-member:hover {
      transform: translateY(-10px);
    }

    .header-section h2 {
      font-size: 1.8rem;
    }
  }
</style>

<body>
  <?php include 'navbar.php'; ?>

  <main class="container-profile">
    <div class="header-section" data-aos="fade-down">
      <h2>Struktur Pemerintahan Desa</h2>
      <p style="color: var(--text-gray);">Klik untuk detail tugas dan fungsi setiap jabatan</p>
    </div>

    <div class="perangkat-list">
      <?php if (count($list_perangkat) > 0): ?>
        <?php foreach ($list_perangkat as $pd): ?>
          <div class="card-member" onclick="showModal('<?= $pd['slug']; ?>')" data-aos="fade-left">
            <div class="photo-wrapper">
              <img src="<?= $pd['foto']; ?>" alt="<?= $pd['nama']; ?>">
            </div>
            <div class="member-details">
              <h3><?= htmlspecialchars($pd['nama']); ?></h3>
              <p><?= htmlspecialchars($pd['jabatan']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="text-align: center; color: var(--text-gray);">Data belum tersedia.</p>
      <?php endif; ?>
    </div>
  </main>

  <div id="modalPerangkat" class="modal-custom" onclick="closeModalExtern(event)">
    <div class="modal-box">
      <span onclick="closeModal()" style="position: absolute; top: 20px; right: 25px; font-size: 35px; cursor: pointer; color: var(--text-gray);">&times;</span>
      <h3 id="m-title" style="color: var(--primary-blue); font-size: 1.6rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px;"></h3>
      <p id="m-body" style="line-height: 1.8; color: var(--text-dark); text-align: justify; font-size: 1rem;"></p>
    </div>
  </div>

  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    const dataPerangkat = <?= json_encode($list_perangkat); ?>;
    const dataMap = {};

    dataPerangkat.forEach(item => {
      dataMap[item.slug] = {
        title: item.jabatan + " - " + item.nama,
        body: item.tugas_fungsi
      };
    });

    function showModal(slug) {
      const info = dataMap[slug];
      if (info) {
        document.getElementById("m-title").innerText = info.title;
        document.getElementById("m-body").innerText = info.body;
        document.getElementById("modalPerangkat").classList.add("active");
        document.body.style.overflow = "hidden";
      }
    }

    function closeModal() {
      document.getElementById("modalPerangkat").classList.remove("active");
      document.body.style.overflow = "auto";
    }

    function closeModalExtern(e) {
      if (e.target.id === "modalPerangkat") closeModal();
    }

    AOS.init({
      duration: 800,
      once: true
    });
  </script>

  <?php include 'footer.php'; ?>
</body>

</html>
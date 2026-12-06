<?php
session_start();
include 'config.php';

// Ambil data dari database
$query_infra = mysqli_query($koneksi, "SELECT * FROM infrastruktur");
$list_infra = [];
$js_data = [];

if ($query_infra) {
    while ($row = mysqli_fetch_assoc($query_infra)) {
        $list_infra[] = $row;

        // Konversi string "Label:Nilai" menjadi Array untuk JavaScript
        $jumlah_arr = [];
        if (!empty($row['jumlah_data'])) {
            $parts = explode(',', $row['jumlah_data']);
            foreach ($parts as $p) {
                $detail = explode(':', $p);
                if (count($detail) == 2) {
                    $jumlah_arr[] = ['label' => trim($detail[0]), 'total' => (int)trim($detail[1])];
                }
            }
        }

        $js_data[$row['slug']] = [
            'title' => $row['title'],
            'desc' => $row['full_desc'],
            'jumlah' => $jumlah_arr,
            'images' => !empty($row['images']) ? explode(',', $row['images']) : []
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --primary: #3b82f6;
        --dark: #1e293b;
        --light: #f8fafc;
    }

    body {
        background: var(--light);
        font-family: 'Inter', sans-serif;
        margin: 0;
    }

    .container {
        max-width: 1200px;
        margin: auto;
        padding: 60px 20px;
    }

    .title {
        text-align: center;
        margin-bottom: 50px;
    }

    .title h1 {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .title p {
        color: #64748b;
        font-size: 1.1rem;
    }

    /* Layout Grid agar card berjejer ke samping */
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .card {
        background: white;
        padding: 40px 30px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9;
    }

    .card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 35px rgba(59, 130, 246, 0.1);
        border-color: var(--primary);
    }

    .card i {
        font-size: 3.5rem;
        color: var(--primary);
        margin-bottom: 20px;
        display: block;
    }

    .card h3 {
        font-size: 1.5rem;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .card p {
        color: #64748b;
        line-height: 1.6;
    }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        inset: 0;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: white;
        padding: 30px;
        width: 100%;
        max-width: 650px;
        /* Lebar maksimal diperkecil sedikit agar proposional */
        max-height: 90vh;
        /* Agar modal tidak lebih tinggi dari layar */
        border-radius: 25px;
        position: relative;
        overflow-y: auto;
        /* Jika isi sangat panjang, hanya bagian dalam yang scroll */
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        animation: zoomIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.9);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes slideDown {
        from {
            transform: translateY(-30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-content::-webkit-scrollbar {
        width: 6px;
    }

    .modal-content::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .close {
        position: sticky;
        /* Tetap terlihat saat di-scroll */
        top: 0;
        float: right;
        font-size: 1.8rem;
        cursor: pointer;
        color: #94a3b8;
        line-height: 1;
        z-index: 10;
        transition: 0.2s;
    }

    .close:hover {
        color: var(--dark);
    }

    #modalJumlahBox {
        background: #f1f5f9;
        padding: 20px;
        border-radius: 15px;
        margin: 20px 0;
    }

    .jumlah-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .jumlah-item:last-child {
        border: none;
    }

    .counter {
        font-weight: 800;
        color: var(--primary);
        font-size: 1.2rem;
    }

    .modal-images {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 25px;
    }

    .modal-images img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 15px;
        cursor: zoom-in;
        transition: 0.3s;
    }

    .modal-images img:hover {
        filter: brightness(0.8);
    }

    /* Lightbox Preview */
    #imgLightbox {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.9);
        z-index: 10000;
        justify-content: center;
        align-items: center;
    }

    #imgPreview {
        max-width: 90%;
        max-height: 90%;
        border-radius: 10px;
    }

    @media (max-width: 768px) {
        .modal-images {
            grid-template-columns: 1fr;
        }
    }
</style>

<body>
    <?php include 'navbar.php'; ?>

    <main>
        <div class="container">
            <div class="title" data-aos="fade-down">
                <h1>Fasilitas & Infrastruktur Desa</h1>
                <p>Membangun desa yang mandiri melalui penyediaan fasilitas umum berkualitas.</p>
            </div>

            <div class="grid">
                <?php if (!empty($list_infra)): ?>
                    <?php foreach ($list_infra as $infra): ?>
                        <div class="card" onclick="openModal('<?= $infra['slug']; ?>')" data-aos="zoom-in">
                            <i class="<?= $infra['icon']; ?>"></i>
                            <h3><?= htmlspecialchars($infra['title']); ?></h3>
                            <p><?= htmlspecialchars($infra['short_desc']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; grid-column: 1/-1;">Data belum diinput oleh admin.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="modal" id="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2 id="modalTitle" style="color: var(--dark); border-bottom: 2px solid var(--primary); padding-bottom: 10px;"></h2>
                <p id="modalDescription" style="line-height: 1.8; color: #475569; margin-top: 20px;"></p>

                <div id="modalJumlahBox">
                    <p style="margin-top:0;"><strong>Data Statistik Fasilitas:</strong></p>
                    <div id="modalJumlah"></div>
                </div>

                <div class="modal-images" id="modalImages"></div>
            </div>
        </div>

        <div id="imgLightbox" onclick="closeImagePreview()">
            <img id="imgPreview" src="" alt="Preview">
        </div>
    </main>

    <a href="login.php" class="floating-login-btn">
        Login
    </a>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        const dataInfra = <?= json_encode($js_data); ?>;

        function openModal(slug) {
            const item = dataInfra[slug];
            if (!item) return;

            document.getElementById('modalTitle').innerText = item.title;
            document.getElementById('modalDescription').innerText = item.desc;

            // Isi data statistik
            const jumlahEl = document.getElementById('modalJumlah');
            jumlahEl.innerHTML = '';
            if (item.jumlah.length > 0) {
                item.jumlah.forEach(j => {
                    const div = document.createElement('div');
                    div.className = 'jumlah-item';
                    div.innerHTML = `<span>${j.label}</span><span class="counter">0</span>`;
                    jumlahEl.appendChild(div);
                    animateCounter(div.querySelector('.counter'), j.total);
                });
            } else {
                jumlahEl.innerHTML = '<p style="margin:0; color:#64748b;">Detail data tidak tersedia.</p>';
            }

            // Isi gambar
            const imgContainer = document.getElementById('modalImages');
            imgContainer.innerHTML = '';
            item.images.forEach(src => {
                if (src.trim() !== "") {
                    const img = document.createElement('img');
                    img.src = src.trim();
                    img.onclick = (e) => {
                        e.stopPropagation();
                        previewImage(src.trim());
                    };
                    imgContainer.appendChild(img);
                }
            });

            // Tampilkan Modal dengan class active
            const modal = document.getElementById('modal');
            modal.classList.add('active'); // Menggunakan class active untuk display flex
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('modal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function animateCounter(el, to) {
            let count = 0;
            const duration = 1000; // 1 detik
            const stepTime = 50;
            const increment = to / (duration / stepTime);

            const timer = setInterval(() => {
                count += increment;
                if (count >= to) {
                    el.innerText = to;
                    clearInterval(timer);
                } else {
                    el.innerText = Math.floor(count);
                }
            }, stepTime);
        }

        function previewImage(src) {
            document.getElementById("imgPreview").src = src;
            document.getElementById("imgLightbox").style.display = "flex";
        }

        function closeImagePreview() {
            document.getElementById("imgLightbox").style.display = "none";
        }

        // Tutup modal jika klik di luar box
        window.onclick = function(event) {
            const modal = document.getElementById('modal');
            if (event.target === modal) closeModal();
        }
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>
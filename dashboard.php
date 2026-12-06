<?php
session_start();
include 'config.php';

// 1. Ambil semua pengaturan dari database
$query_p = mysqli_query($koneksi, "SELECT * FROM pengaturan");
$p = [];
while ($row = mysqli_fetch_assoc($query_p)) {
    $p[$row['p_key']] = $row['p_value'];
}

// 2. Memproses data anggaran untuk Chart.js
$anggaran_raw = explode(',', $p['data_anggaran'] ?? '');
$labels_anggaran = [];
$values_anggaran = [];
foreach ($anggaran_raw as $item) {
    $parts = explode(':', $item);
    if (count($parts) == 2) {
        $labels_anggaran[] = trim($parts[0]);
        $values_anggaran[] = trim($parts[1]);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <?php include 'head.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- CSS VARIABLES & RESET --- */
        :root {
            --primary-color: #4CAF50;
            --secondary-color: #2196F3;
            --dark-bg: #2c3e50;
            --light-bg: #f4f7f6;
            --text-dark: #333;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-dark);
            background-color: #fff;
            overflow-x: hidden;
        }

        /* --- SLIDER SECTION --- */
        .slider {
            position: relative;
            height: 60vh;
            min-height: 400px;
            width: 100%;
            overflow: hidden;
        }

        @media (min-width: 992px) {
            .slider {
                height: 85vh;
            }
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
        }

        .slide.active {
            opacity: 1;
        }

        .caption {
            text-align: center;
            color: white;
            z-index: 10;
            padding: 20px;
            border-radius: 10px;
            max-width: 80%;
        }

        .caption h2 {
            font-size: 2.5rem;
            margin: 0;
            text-transform: uppercase;
            color : #4a90e2
        }

        .caption p {
            font-size: 1.2rem;
            margin: 10px 0 0;
        }

        .prev,
        .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.3);
            color: white;
            border: none;
            padding: 15px;
            cursor: pointer;
            z-index: 100;
            border-radius: 50%;
        }

        .next {
            right: 20px;
        }

        .prev {
            left: 20px;
        }

        /* --- LAYOUT CONTAINER --- */
        .container-modern {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            padding: 60px 0;
        }

        /* --- SAMBUTAN SECTION --- */
        .sambutan-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            align-items: start;
        }

        @media (min-width: 768px) {
            .sambutan-content {
                grid-template-columns: 350px 1fr;
            }
        }

        .sambutan-photo {
            text-align: center;
            background: var(--light-bg);
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .sambutan-photo img {
            width: 100%;
            max-width: 280px;
            border-radius: 15px;
            object-fit: cover;
        }

        .isi-sambutan {
            line-height: 1.8;
            text-align: justify;
            font-size: 1.05rem;
        }

        /* --- STATISTIK SECTION --- */
        .statistik {
            background: var(--dark-bg);
            color: white;
            padding: 60px 20px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            text-align: center;
        }

        @media (min-width: 992px) {
            .statistik {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .stat-box h3 {
            font-size: 2.5rem;
            color: #4a90e2;
            margin: 0;
        }

        .stat-box p {
            margin-top: 5px;
            font-size: 1rem;
            color: #bdc3c7;
        }

        /* --- MAP & CHART --- */
        #map {
            height: 400px;
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .chart-container {
            position: relative;
            height: 350px;
            width: 100%;
            margin-top: 30px;
        }

        /* --- FLOATING LOGIN --- */
        .floating-login-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 5px 20px rgba(76, 175, 80, 0.4);
            z-index: 1000;
            transition: 0.3s;
        }

        .floating-login-btn:hover {
            transform: scale(1.1);
            background: #388E3C;
        }

        h2.section-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 40px;
            position: relative;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="slider">
        <div class="slide active" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('images/gambar7.jpg');">
            <div class="caption">
                <p>Selamat Datang di</p>
                <h2>Website Resmi Desa</h2>
                <p>Kedung Pomahan Wetan</p>
            </div>
        </div>
        <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('images/gambar6.jpg');">
            <div class="caption">
                <p>Selamat Datang di</p>
                <h2>Website Resmi Desa</h2>
                <p>Kedung Pomahan Wetan</p>
            </div>
        </div>
        <button class="prev" onclick="showPrevSlide()">&#10094;</button>
        <button class="next" onclick="showNextSlide()">&#10095;</button>
    </div>

    <main>
        <section class="container-modern" data-aos="fade-up">
            <h2 class="section-title">Sambutan Kepala Desa</h2>
            <div class="sambutan-content">
                <div class="sambutan-photo">
                    <img src="<?= $p['foto_kades']; ?>" alt="Kepala Desa">
                    <div style="margin-top: 15px;">
                        <p style="margin: 0; font-size: 1.2rem; font-weight: bold;"><?= $p['nama_kades']; ?></p>
                        <p style="margin: 0; color: #777;"><?= $p['jabatan_kades']; ?></p>
                    </div>
                </div>

                <div class="sambutan-text">
                    <p style="font-weight: bold; font-size: 1.1rem;">Assalamu’alaikum Warahmatullahi Wabarakatuh,</p>
                    <div class="isi-sambutan">
                        <?= nl2br($p['sambutan_kades']); ?>
                    </div>
                    <h2></h2>
                        <p><strong>Hormat Kami,</strong><br>Pemerintah Desa Kedung Pomahan Wetan</p>
                </div>
            </div>
        </section>

        <section style="background: var(--light-bg);">
            <div class="container-modern" data-aos="fade-up">
                <h2 class="section-title">Lokasi Kantor Desa</h2>
                <p style="text-align: center; color: #666; margin-bottom: 30px;">
                    <i class="fas fa-map-marker-alt"></i> <?= $p['alamat_desa']; ?>
                </p>
                <div id="map"></div>
            </div>
        </section>

        <section class="container-modern" data-aos="fade-up">
            <h2 class="section-title">Transparansi Anggaran 2025</h2>
            <div class="chart-container">
                <canvas id="anggaranChart"></canvas>
            </div>
        </section>

        <section class="statistik" data-aos="fade-up">
            <div class="stat-box">
                <h3><?= $p['jml_penduduk'] ?? '0'; ?></h3>
                <p>Total Penduduk</p>
            </div>
            <div class="stat-box">
                <h3><?= $p['jml_rt'] ?? '0'; ?></h3>
                <p>Jumlah RT</p>
            </div>
            <div class="stat-box">
                <h3><?= $p['jml_dusun'] ?? '0'; ?></h3>
                <p>Jumlah Dusun</p>
            </div>
            <div class="stat-box">
                <h3><?= $p['luas_wilayah'] ?? '0'; ?></h3>
                <p>Luas Wilayah (Ha)</p>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <a href="login.php" class="floating-login-btn">
        Login
    </a>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Slider Logic
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');

        function showSlide(n) {
            slides[currentSlide].classList.remove('active');
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        function showNextSlide() {
            showSlide(currentSlide + 1);
        }

        function showPrevSlide() {
            showSlide(currentSlide - 1);
        }
        setInterval(showNextSlide, 6000);

        // Leaflet Map Logic
        const lat = <?= $p['maps_lat'] ?? -6.2; ?>;
        const lng = <?= $p['maps_lng'] ?? 106.8; ?>;
        const map = L.map('map').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup('Kantor Desa Kedung Pomahan Wetan').openPopup();

        // Chart.js Logic
        const ctx = document.getElementById('anggaranChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels_anggaran); ?>,
                datasets: [{
                    label: 'Anggaran (Juta Rp)',
                    data: <?= json_encode($values_anggaran); ?>,
                    backgroundColor: [
                        'rgba(76, 175, 80, 0.7)',
                        'rgba(33, 150, 243, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(244, 67, 54, 0.7)',
                        'rgba(156, 39, 176, 0.7)'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2,
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
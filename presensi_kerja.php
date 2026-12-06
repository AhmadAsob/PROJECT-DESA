<?php
session_start();
include "config.php";

if (!isset($_SESSION['login_pegawai'])) {
    header("Location: login.php");
    exit;
}

$nip = $_SESSION['nip'] ?? '';

// Buat folder upload jika belum ada
$uploadDir = "uploads/presensi/";
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ====== 1. CEK STATUS presensi HARI INI ======
$tanggal_hari_ini = date('Y-m-d');
$cek_db = mysqli_query($koneksi, "SELECT * FROM presensi WHERE nip='$nip' AND tanggal='$tanggal_hari_ini'");
$data_absen = mysqli_fetch_assoc($cek_db);

$sudah_in = false;
$sudah_out = false;

if ($data_absen) {
    if (!empty($data_absen['jam_masuk'])) $sudah_in = true;
    if (!empty($data_absen['jam_pulang'])) $sudah_out = true;
}

// ====== 2. SIMPAN PROSES presensi ======
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');

    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');
    $coords = mysqli_real_escape_string($koneksi, $_POST['coordinates'] ?? '');
    $coordinates = explode(',', $coords);
    $latitude = trim($coordinates[0] ?? '');
    $longitude = trim($coordinates[1] ?? '');

    // LOGIKA CLOCK IN
    if (isset($_POST['clockin'])) {
        if ($sudah_in) {
            $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'Anda sudah Clock In hari ini.'];
        } else {
            $fotoName = "";
            if (!empty($_POST['image_data'])) {
                $img = $_POST['image_data'];
                $img = str_replace('data:image/png;base64,', '', $img);
                $img = str_replace(' ', '+', $img);
                $data = base64_decode($img);
                $fotoName = "IN_" . $nip . "_" . date('Ymd_His') . ".png";
                file_put_contents($uploadDir . $fotoName, $data);
            }

            // MENGGUNAKAN lat_masuk DAN long_masuk
            $sql = "INSERT INTO presensi (nip, tanggal, jam_masuk, foto_masuk, lat_masuk, long_masuk, alamat, status)
                    VALUES ('$nip', '$tanggal', '$jam', '$fotoName', '$latitude', '$longitude', '$alamat', 'hadir')";

            if (mysqli_query($koneksi, $sql)) {
                $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Clock In berhasil dicatat.'];
            } else {
                $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'Terjadi kesalahan database.'];
            }
        }
        header("Location: presensi_kerja.php");
        exit;
    }

    // LOGIKA CLOCK OUT
    if (isset($_POST['clockout'])) {
        if (!$sudah_in) {
            $_SESSION['swal'] = ['icon' => 'warning', 'title' => 'Peringatan', 'text' => 'Anda belum Clock In hari ini.'];
        } elseif ($sudah_out) {
            $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'Anda sudah Clock Out hari ini.'];
        } else {
            $fotoName = "";
            if (!empty($_POST['image_data'])) {
                $img = $_POST['image_data'];
                $img = str_replace('data:image/png;base64,', '', $img);
                $img = str_replace(' ', '+', $img);
                $data = base64_decode($img);
                $fotoName = "OUT_" . $nip . "_" . date('Ymd_His') . ".png";
                file_put_contents($uploadDir . $fotoName, $data);
            }

            // MENGGUNAKAN lat_pulang DAN long_pulang
            $sql = "UPDATE presensi SET 
                    jam_pulang='$jam', 
                    status='pulang', 
                    foto_pulang='$fotoName', 
                    lat_pulang='$latitude', 
                    long_pulang='$longitude', 
                    alamat='$alamat' 
                    WHERE nip='$nip' AND tanggal='$tanggal'";

            if (mysqli_query($koneksi, $sql)) {
                $_SESSION['swal'] = ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Clock Out berhasil dicatat.'];
            } else {
                $_SESSION['swal'] = ['icon' => 'error', 'title' => 'Gagal!', 'text' => 'Gagal menyimpan data pulang.'];
            }
        }
        header("Location: presensi_kerja.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'head_pegawai.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>
    <div class="main-content">
        <div class="presensi-container">
            <div class="presensi-header">
                <h2>Presensi Pegawai</h2>
                <p>Selesaikan tugas Anda dengan penuh tanggung jawab.</p>
            </div>

            <form method="post" enctype="multipart/form-data" id="form-presensi" class="card shadow-sm">
                <div class="clock-display">
                    <i class="far fa-clock"></i>
                    <input type="text" id="clock" readonly>
                    <small><?= date('l, d F Y'); ?></small>
                </div>

                <div class="grid-layout">
                    <div class="upload-section">
                        <div class="camera-container">
                            <video id="webcam" autoplay playsinline></video>
                            <canvas id="canvas" style="display:none;"></canvas>
                            <img id="preview" src="#" style="display:none;">
                            <div id="camera-placeholder">
                                <i class="fas fa-camera fa-2x"></i>
                                <span>Kamera Belum Aktif</span>
                            </div>
                        </div>
                        
                        <div class="camera-controls">
                            <button type="button" id="start-camera" class="btn-camera">
                                <i class="fas fa-video"></i> Aktifkan Kamera
                            </button>
                            <button type="button" id="take-photo" class="btn-camera btn-capture" style="display:none;">
                                <i class="fas fa-camera"></i> Ambil Foto
                            </button>
                            <button type="button" id="retake-photo" class="btn-camera btn-retake" style="display:none;">
                                <i class="fas fa-sync"></i> Foto Ulang
                            </button>
                        </div>

                        <input type="hidden" name="image_data" id="image_data" required>

                        <?php if ($sudah_in && !$sudah_out): ?>
                            <small style="color: #f59e0b; display: block; margin-top: 5px; text-align: center;">
                                <i class="fas fa-info-circle"></i> Ambil foto baru untuk Clock Out
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="location-section">
                        <div class="info-item">
                            <label><i class="fas fa-map-marker-alt"></i> Koordinat</label>
                            <input type="text" id="coordinates" name="coordinates" readonly placeholder="Mendeteksi GPS...">
                        </div>
                        <div class="info-item">
                            <label><i class="fas fa-location-dot"></i> Alamat Terdeteksi</label>
                            <textarea id="address-display" readonly placeholder="Mencari alamat..."></textarea>
                            <input type="hidden" id="alamat" name="alamat">
                        </div>
                    </div>
                </div>

                <div class="button-action-group">
                    <?php if (!$sudah_in): ?>
                        <button type="submit" name="clockin" class="btn-presensi btn-in">
                            <i class="fas fa-sign-in-alt"></i> Clock In Sekarang
                        </button>
                    <?php elseif ($sudah_in && !$sudah_out): ?>
                        <div class="status-badge status-in" style="margin-bottom: 10px; width: 100%;">
                            <i class="fas fa-check-circle"></i> Masuk pada <?= $data_absen['jam_masuk']; ?>
                        </div>
                        <button type="submit" name="clockout" class="btn-presensi btn-out">
                            <i class="fas fa-sign-out-alt"></i> Clock Out Sekarang
                        </button>
                    <?php else: ?>
                        <div class="status-badge status-in">
                            <i class="fas fa-check-circle"></i> In: <?= $data_absen['jam_masuk']; ?>
                        </div>
                        <div class="status-badge status-out">
                            <i class="fas fa-door-open"></i> Out: <?= $data_absen['jam_pulang']; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </form>

            <div class="footer-text">
                &copy; <?= date('Y'); ?> Desa Kedung Pomahan Wetan
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            <?php if (isset($_SESSION['swal'])): ?>
                Swal.fire({
                    icon: '<?= $_SESSION['swal']['icon']; ?>',
                    title: '<?= $_SESSION['swal']['title']; ?>',
                    text: '<?= $_SESSION['swal']['text']; ?>',
                    timer: 2500,
                    showConfirmButton: false,
                    borderRadius: '15px'
                });
                <?php unset($_SESSION['swal']); ?>
            <?php endif; ?>

            const video = document.getElementById('webcam');
            const canvas = document.getElementById('canvas');
            const preview = document.getElementById('preview');
            const startBtn = document.getElementById('start-camera');
            const captureBtn = document.getElementById('take-photo');
            const retakeBtn = document.getElementById('retake-photo');
            const placeholder = document.getElementById('camera-placeholder');
            const imageDataInput = document.getElementById('image_data');

            startBtn.addEventListener('click', async function() {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
                    video.srcObject = stream;
                    video.style.display = 'block';
                    placeholder.style.display = 'none';
                    startBtn.style.display = 'none';
                    captureBtn.style.display = 'inline-block';
                } catch (err) {
                    console.error("Error accessing camera: ", err);
                    alert("Tidak dapat mengakses kamera. Pastikan Anda memberikan izin.");
                }
            });

            captureBtn.addEventListener('click', function() {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);
                
                const dataUrl = canvas.toDataURL('image/png');
                imageDataInput.value = dataUrl;
                
                preview.src = dataUrl;
                preview.style.display = 'block';
                video.style.display = 'none';
                captureBtn.style.display = 'none';
                retakeBtn.style.display = 'inline-block';

                // Stop camera stream
                const stream = video.srcObject;
                const tracks = stream.getTracks();
                tracks.forEach(track => track.stop());
            });

            retakeBtn.addEventListener('click', async function() {
                preview.style.display = 'none';
                imageDataInput.value = "";
                retakeBtn.style.display = 'none';
                
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
                    video.srcObject = stream;
                    video.style.display = 'block';
                    captureBtn.style.display = 'inline-block';
                } catch (err) {
                    alert("Tidak dapat mengaktifkan kamera kembali.");
                }
            });

            // Prevent form submit if image not captured
            $('#form-presensi').on('submit', function(e) {
                if ($('#image_data').val() === "") {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Foto Wajib!',
                        text: 'Silakan ambil foto selfie terlebih dahulu.'
                    });
                }
            });
        });

        function updateClock() {
            const now = new Date();
            document.getElementById("clock").value = now.toLocaleTimeString('id-ID', {
                hour12: false
            });
        }
        setInterval(updateClock, 1000);
        updateClock();

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                alert("Browser Anda tidak mendukung fitur lokasi.");
            }
        }

        function showPosition(position) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            document.getElementById("coordinates").value = lat + ", " + lon;

            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
                .then(response => response.json())
                .then(data => {
                    const fullAddress = data.display_name || "Alamat ditemukan";
                    document.getElementById("alamat").value = fullAddress;
                    document.getElementById("address-display").innerText = "Lokasi: " + fullAddress;
                })
                .catch(() => {
                    document.getElementById("alamat").value = "Lokasi terdeteksi (Koordinat)";
                });
        }

        function showError(error) {
            let msg = "Terjadi kesalahan lokasi.";
            if (error.code == 1) msg = "Izin lokasi ditolak. Harap izinkan GPS.";
            alert(msg);
        }

        window.onload = getLocation;
    </script>

    <style>
        /* Container Styling */
        .presensi-container {
            max-width: 800px;
            margin: 0 auto;
            padding-bottom: 50px;
        }

        .presensi-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .presensi-header h2 {
            color: var(--primary);
            font-weight: 800;
        }

        .presensi-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Clock Styling */
        .clock-display {
            text-align: center;
            padding: 20px;
            background: var(--primary-soft);
            border-radius: 15px;
            margin-bottom: 25px;
        }

        #clock {
            background: transparent;
            border: none;
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            text-align: center;
            width: 100%;
            outline: none;
            display: block;
        }

        .clock-display small {
            color: var(--text-muted);
            font-weight: 600;
        }

        /* Grid & Layout */
        .grid-layout {
            display: grid;
            grid-template-columns: 1fr;
            /* Default Mobile */
            gap: 20px;
            margin-bottom: 25px;
        }

        /* Camera Section Styling */
        .camera-container {
            width: 100%;
            height: 250px;
            border: 2px dashed #cbd5e1;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: #f8fafc;
            margin-bottom: 15px;
        }

        #webcam {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        #preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        #camera-placeholder {
            text-align: center;
            color: var(--text-muted);
        }

        #camera-placeholder span {
            display: block;
            margin-top: 10px;
            font-weight: 600;
        }

        .camera-controls {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn-camera {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-camera:hover {
            opacity: 0.9;
        }

        .btn-capture {
            background: #10b981;
        }

        .btn-retake {
            background: #64748b;
        }

        /* Info Items */
        .info-item label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .info-item input,
        .info-item textarea {
            width: 100%;
            padding: 12px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.9rem;
            color: var(--text-main);
        }

        .info-item textarea {
            height: 80px;
            resize: none;
        }

        /* Buttons & Badges */
        .button-action-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-presensi {
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-in {
            background: #10b981;
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .btn-out {
            background: #f59e0b;
            color: white;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }

        .btn-disabled {
            background: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .status-badge {
            padding: 14px;
            border-radius: 12px;
            text-align: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .status-in {
            background: #dcfce7;
            color: #166534;
        }

        .status-out {
            background: #fee2e2;
            color: #991b1b;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* Desktop View */
        @media (min-width: 768px) {
            .grid-layout {
                grid-template-columns: 250px 1fr;
            }

            .button-action-group {
                flex-direction: row;
            }

            .custom-upload {
                height: 100%;
                min-height: 200px;
            }
        }
    </style>
</body>

</html>
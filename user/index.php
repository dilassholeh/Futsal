<?php
session_start();
if (isset($_SESSION['admin_id'])) $_SESSION['user_id'] = $_SESSION['admin_id'];
include '../includes/koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$current_date = date('Y-m-d');
$esc_date = $conn->real_escape_string($current_date);
$query = "SELECT e.*, k.nama as kategori_nama 
          FROM event e 
          LEFT JOIN kategori k ON e.kategori_id = k.id 
          WHERE e.tanggal_berakhir >= '$esc_date'
          ORDER BY e.tanggal_mulai ASC";
$result = $conn->query($query);

$notifBaru = 0;
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
  $user_id = $conn->real_escape_string($_SESSION['user_id']);
  $res2 = $conn->query("SELECT COUNT(*) AS jumlah_baru FROM pesan WHERE user_id='$user_id' AND status='baru'");
  if ($res2) {
    $notifBaruData = $res2->fetch_assoc();
    $notifBaru = $notifBaruData['jumlah_baru'] ?? 0;
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zona Futsal</title>
  <link rel="stylesheet" href="./assets/css/style.css?v=<?php echo filemtime('./assets/css/style.css'); ?>">
  <link href="https://unpkg.com/boxicons@latest/css/boxicons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <?php include './pages/header.php'; ?>
  <div class="header-space"></div>

  <section class="hero">
    <div class="hero-left">
      <h1><i class='bx bxs-star'></i> Bermain Lebih Seru di ZonaFutsal</h1>
      <p>Booking cepat, lapangan terawat, dan suasana kompetitif yang friendly. Pilih jam, bayar, dapatkan konfirmasi instan — semua dari ponsel Anda. Ajak tim, buat jadwal latihan, atau gelar turnamen dengan mudah.</p>
      <a class="btn-primary" href="sewa.php"><i class='bx bx-door-open'></i>&nbsp; Booking Sekarang</a>
    </div>
    <div class="hero-right">
      <img src="./assets/image/Utama.jpg" alt="hero">
    </div>
  </section>

  <section class="small-features">
    <div class="feature-item"><i class='bx bx-check-circle'></i>
      <div><strong>Lapangan Terawat</strong>
        <div style="font-size:13px;color:var(--muted)">Pengecekan harian & standar kualitas</div>
      </div>
    </div>
    <div class="feature-item"><i class='bx bx-time-five'></i>
      <div><strong>Booking 24/7</strong>
        <div style="font-size:13px;color:var(--muted)">Pesan kapan saja, kapan pun</div>
      </div>
    </div>
    <div class="feature-item"><i class='bx bx-wallet'></i>
      <div><strong>Pembayaran Transfer Bank</strong>
        <div style="font-size:13px;color:var(--muted)">Mendukung pembayaran via rekening bank</div>
      </div>
    </div>
    <div class="feature-item"><i class='bx bx-trophy'></i>
      <div><strong>Event & Turnamen</strong>
        <div style="font-size:13px;color:var(--muted)">Dukungan penuh untuk event komunitas</div>
      </div>
    </div>
  </section>

  <section class="feature-section">
    <h2>Fitur Unggulan</h2>
    <p>Platform kami dirancang untuk kenyamanan pemain dan pemilik lapangan. Integrasi jadwal, notifikasi, dan riwayat transaksi membuat manajemen menjadi mudah.</p>
    <div class="feature-main-box"><img src="./assets/image/Second.jpg" alt="fitur utama"></div>
    <div class="feature-boxes">
      <div class="feature-box"><img src="./assets/image/Lapangan1.jpg" alt=""></div>
      <div class="feature-box"><img src="./assets/image/Lapangan2.jpg" alt=""></div>
      <div class="feature-box"><img src="./assets/image/Lapangan3.jpg" alt=""></div>
    </div>
  </section>

  <section class="adv-section">
    <div class="adv-grid">
      <div class="adv-left">
        <h2 style="color:var(--green);font-size:28px;margin-bottom:6px">Keunggulan ZonaFutsal</h2>
        <p style="color:var(--muted);max-width:520px">Kami mengutamakan pengalaman terbaik — dari kualitas lapangan, kenyamanan fasilitas, hingga layanan pelanggan. Cocok untuk latihan rutin maupun event besar.</p>
        <ul class="adv-list">
          <li><i class='bx bx-check'></i>
            <div><strong>Lapangan Premium</strong>
              <div style="font-size:13px;color:var(--muted)">Permukaan rata & aman untuk permainan</div>
            </div>
          </li>
          <li><i class='bx bx-check'></i>
            <div><strong>Fasilitas Lengkap</strong>
              <div style="font-size:13px;color:var(--muted)">Ruang ganti, shower, dan area istirahat</div>
            </div>
          </li>
          <li><i class='bx bx-check'></i>
            <div><strong>Support Event</strong>
              <div style="font-size:13px;color:var(--muted)">Paket turnamen & manajemen jadwal</div>
            </div>
          </li>
          <li><i class='bx bx-check'></i>
            <div><strong>Customer Care</strong>
              <div style="font-size:13px;color:var(--muted)">Respon cepat & solutif</div>
            </div>
          </li>
        </ul>
      </div>
      <div>
        <div class="adv-right"><img src="./assets/image/Second.jpg" alt="keunggulan"></div>
        <div class="adv-thumbs">
          <div class="thumb"><img src="./assets/image/Lapangan1.jpg" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
          <div class="thumb"><img src="./assets/image/Lapangan2.jpg" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
          <div class="thumb"><img src="./assets/image/Lapangan3.jpg" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="digital">
    <div class="digital-left"><img src="./assets/image/Utama.jpg" alt="digital"></div>
    <div class="digital-right">
      <h2><i class='bx bx-device-landscape'></i>&nbsp; Digital Booking System</h2>
      <p>Reservasi lapangan jadi super simpel: pilih slot, isi data tim, bayar — selesai. Sistem kami menampilkan ketersediaan real-time, menghindari double-booking, dan mengirimkan konfirmasi instan ke pengguna.</p>
      <p>Fitur unggulan:</p>
      <div class="digital-features">
        <div class="df-item"><i class='bx bx-calendar-check'></i> Real-time slot</div>
        <div class="df-item"><i class='bx bx-bell'></i> Notifikasi & reminder</div>
        <div class="df-item"><i class='bx bx-user'></i> Profil & riwayat</div>
      </div>
      <p style="margin-top:14px;color:rgba(255,255,255,0.9)">Cocok untuk pemain rekreasional maupun organizer turnamen. Semua dapat diatur cepat tanpa perlu intervensi manual.</p>
    </div>
  </section>

  <section class="lokasi-section" id="lokasi">
    <div class="lokasi-info">
      <h2>Lokasi ZonaFutsal</h2>
      <div class="lokasi-detail">
        <i class='bx bxs-map'></i>
        <div>
          <p>Jl. Tidar No.17, Kloncing, Karangrejo, Kec. Sumbersari, Kabupaten Jember, Jawa Timur 68124</p>
        </div>
      </div>
    </div>
    <div class="lokasi-map-full">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.3266638733494!2d113.72363987432873!3d-8.169807481874903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd695cfe9894601%3A0xc9639ab1c93a874a!2sZona%20Futsal!5e0!3m2!1sid!2sid!4v1764759792532!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </section>

  <?php include './pages/footer.php'; ?>
</body>

</html>
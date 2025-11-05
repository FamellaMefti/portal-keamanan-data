<?php
// Hitung base path relatif terhadap file ini (agar link tetap benar jika file dipindah ke subfolder)
$base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

// Daftar modul praktikum
$modules = [
  [
    'title' => 'Broken Access Control',
    'desc'  => 'Praktik perlindungan hak akses antar pengguna.',
    'href'  => 'broken-access-control/index.php',
  ],
  [
    'title' => 'SQL Injection',
    'desc'  => 'Praktik serangan SQL Injection sederhana.',
    'href'  => '#',  // Kosongkan link utama untuk SQL Injection
    'is_group' => true,  // Menandakan ini grup pilihan
  ],
  [
    'title' => 'Upload Vulnerability',
    'desc'  => 'Praktikum keamanan untuk fitur upload file.',
    'href'  => 'upload-vul-main/index.php',
  ],
  [
    'title' => 'XSS (Cross-Site Scripting)',
    'desc'  => 'Latihan serangan XSS dan langkah mitigasinya.',
    'href'  => 'xss/register.php',
  ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Portal Tugas Keamanan Data</title>
  <meta name="description" content="Kumpulan tugas dan latihan keamanan web berbasis PHP untuk pembelajaran keamanan data." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <div class="brand">
        <div class="logo" aria-hidden="true"></div>
        <div>
          <h1>Portal Tugas Keamanan Data</h1>
          <p>Kumpulan tugas & latihan keamanan web berbasis PHP</p>
        </div>
      </div>
    </div>
  </header>

  <main class="wrap">
    <section class="hero">
      <div class="hero-card">
        <h2>Belajar Keamanan Web dengan Praktik Terarah</h2>
        <p>Jelajahi modul-modul inti seperti SQLi, XSS, BAC/IDOR, dan Upload Security. Setiap modul dilengkapi deskripsi singkat agar kamu cepat paham konteks.</p>
        <div class="actions">
          <a class="btn primary" href="#modul">Lihat Modul</a>
        </div>
      </div>
    </section>

    <section id="modul" aria-label="Daftar Modul Keamanan" class="grid">
      <?php foreach ($modules as $m): ?>
        <?php if (isset($m['is_group']) && $m['is_group']): ?>
          <article class="card">
            <div class="card-head">
              <h3><?= htmlspecialchars($m['title']) ?></h3>
            </div>
            <p class="card-desc"><?= htmlspecialchars($m['desc']) ?></p>
            <div class="card-actions">
              <!-- Dua pilihan untuk SQL Injection -->
              <a class="btn primary" href="sqlinjection/create_user_safe.php">Buka Praktikum Safe</a>
              <a class="btn primary" href="sqlinjection/create_user_vul.php">Buka Praktikum Vul</a>
            </div>
          </article>
        <?php else: ?>
          <?php $href = $base . '/' . ltrim($m['href'], '/'); ?>
          <article class="card">
            <div class="card-head">
              <h3><?= htmlspecialchars($m['title']) ?></h3>
            </div>
            <p class="card-desc"><?= htmlspecialchars($m['desc']) ?></p>
            <div class="card-actions">
              <a class="btn primary" href="<?= htmlspecialchars($href) ?>">Buka Praktikum</a>
            </div>
          </article>
        <?php endif; ?>
      <?php endforeach; ?>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap foot">
      <small>© 2025 Portal Keamanan Data • Dibuat untuk pembelajaran</small>
      <small class="muted">Gunakan dengan tanggung jawab & etika.</small>
    </div>
  </footer>
</body>
</html>

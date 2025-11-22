<?php require_once('header.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog & Artikel FF Shop</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f9f9f9;
      color: #333;
    }
    header {
      background-color: #ff6600;
      color: white;
      text-align: center;
      padding: 2rem 1rem;
    }
    header h1 {
      margin: 0;
      font-size: 2rem;
    }
    section {
      max-width: 1100px;
      margin: 3rem auto;
      padding: 0 1rem;
    }
    .intro {
      text-align: center;
      margin-bottom: 2rem;
    }
    .artikel-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
    }
    .artikel-card {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }
    .artikel-card:hover {
      transform: translateY(-5px);
    }
    .artikel-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .artikel-content {
      padding: 1rem 1.5rem;
    }
    .artikel-content h3 {
      color: #222;
      margin-top: 0.5rem;
      font-size: 1.1rem;
    }
    .artikel-content p {
      color: #555;
      font-size: 0.95rem;
    }
    footer {
      text-align: center;
      padding: 1.5rem;
      background-color: #333;
      color: white;
      margin-top: 3rem;
    }
  </style>
</head>
<body>
  <header>
    <h1>Artikel & Berita Terbaru</h1>
    <p>Informasi Terkini Seputar Fashion & Produk FF Shop</p>
  </header>

  <section>
    <div class="intro">
      <p>Temukan artikel dan berita menarik seputar tren fashion, produk terbaru, serta tips berguna dari FF Shop.</p>
    </div>

    <div class="artikel-container">
      <div class="artikel-card">
        <img src="https://via.placeholder.com/400x200?text=Fashion+2025" alt="Tren Fashion 2025">
        <div class="artikel-content">
          <h3>Tren Fashion 2025: Gaya Kasual yang Tetap Elegan</h3>
          <p>Pelajari gaya berpakaian terbaru tahun 2025 yang memadukan kenyamanan dan tampilan stylish.</p>
        </div>
      </div>

      <div class="artikel-card">
        <img src="https://via.placeholder.com/400x200?text=Streetwear+Premium" alt="Koleksi Streetwear Premium">
        <div class="artikel-content">
          <h3>FF Shop Luncurkan Koleksi Baru: Streetwear Premium</h3>
          <p>Koleksi terbaru kami hadir dengan bahan berkualitas tinggi dan desain eksklusif untuk kamu yang aktif dan modis.</p>
        </div>
      </div>

      <div class="artikel-card">
        <img src="https://via.placeholder.com/400x200?text=Tips+Merawat+Baju" alt="Tips Merawat Baju">
        <div class="artikel-content">
          <h3>Tips Merawat Baju Agar Tetap Awet dan Tidak Luntur</h3>
          <p>Beberapa cara sederhana menjaga pakaian favoritmu tetap baru meski sering dipakai.</p>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 FF Shop. Semua Hak Dilindungi.</p>
  </footer>
</body>
</html>
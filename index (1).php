<?php
session_start();
require_once "config/database.php";

$db = new Database();
$conn = $db->connect();

// Ambil semua kategori
$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>3MS Store - Top Up Game Termurah</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
    body { background:#f5f6fa; }
    .header { background:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 10px rgba(0,0,0,0.05); position: sticky; top:0; z-index: 100; }
    .logo { font-weight:700; font-size:20px; color:#2b2b2b; }
    .btn-login { padding:8px 18px; border-radius:25px; border:2px solid #3b5bff; color:#3b5bff; font-weight:600; text-decoration:none; font-size: 14px; }
    .btn-member { padding:8px 18px; border-radius:25px; background:#3b5bff; color:#fff; font-weight:600; text-decoration:none; font-size: 14px; }
    .banner { margin:20px; border-radius:16px; overflow:hidden; }
    .banner img { width:100%; display: block; }
    .filter { display:flex; gap:10px; padding:0 20px; margin-bottom:20px; overflow-x:auto; scrollbar-width: none; }
    .filter button { padding:8px 15px; border-radius:20px; border:1px solid #ddd; background:#fff; cursor:pointer; font-size:13px; white-space: nowrap; }
    .filter button.active { background:#3b5bff; color:#fff; border:none; }
    .section-title { padding:0 20px; font-size:18px; font-weight:700; margin-bottom:15px; }
    .grid { padding:0 20px 100px; display:grid; grid-template-columns:repeat(3,1fr); gap:12px; }
    .card { background:#fff; border-radius:16px; padding:8px; text-align:center; box-shadow:0 3px 10px rgba(0,0,0,0.05); }
    .card img { width:100%; border-radius:12px; aspect-ratio: 1/1; object-fit: cover; }
    .card h4 { margin-top:8px; font-size:11px; font-weight:600; color:#333; }
    .bottom-nav { position:fixed; bottom:0; left:0; right:0; background:#fff; display:flex; justify-content:space-around; padding:12px 0; border-top:1px solid #eee; }
    .bottom-nav a { text-decoration:none; font-size:10px; color:#777; text-align:center; }
    .bottom-nav a.active { color: #3b5bff; font-weight: 600; }
</style>
</head>
<body>

<div class="header">
    <div class="logo">⚡ 3MS Store</div>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="/dashboard" class="btn-member">Member Area</a>
    <?php else: ?>
        <a href="/login" class="btn-login">Masuk</a>
    <?php endif; ?>
</div>

<div class="banner">
    <img src="assets/images/banner.jpg" onerror="this.src='https://placehold.co/800x350/3b5bff/ffffff?text=3MS+STORE+TOPUP'">
</div>

<div class="filter">
    <button class="active">🔥 Populer</button>
    <button>⚡ Instant</button>
    <button>✨ Games</button>
    <button>📱 Pulsa</button>
</div>

<div class="section-title">🔥 Produk Populer</div>

<div class="grid">
<?php foreach($categories as $c): 
$image = !empty($c['image']) ? $c['image'] : 'default.png';
?>
    <a href="/game/<?= $c['slug'] ?>" style="text-decoration:none;">
        <div class="card">
            <img src="assets/images/<?= $image ?>" onerror="this.src='https://placehold.co/200x200/eee/999?text=Game'">
            <h4><?= $c['name'] ?></h4>
        </div>
    </a>
<?php endforeach; ?>
</div>

<div class="bottom-nav">
    <a href="/" class="active">🏠<br>Home</a>
    <a href="/transaksi">📄<br>Transaksi</a>
    <a href="/promo">🏷<br>Promo</a>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="/dashboard">👤<br>Profil</a>
    <?php else: ?>
        <a href="/login">👤<br>Masuk</a>
    <?php endif; ?>
</div>

</body>
</html>

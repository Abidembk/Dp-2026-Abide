<?php
session_start();
$logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? 'Misafir';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakkımızda - ToDoList</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span class="logo-icon">🎯</span> To<span>Do</span>List
            </a>

            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Ana Sayfa</a></li>
                <li><a href="features.php" class="nav-link">Özellikler</a></li>
                <li><a href="about.php" class="nav-link active">Hakkımızda</a></li>
                
                <li class="nav-auth">
                    <?php if($logged_in): ?>
                        <span style="color: #4f46e5; margin-right: 15px;">Hoş geldin, <?php echo htmlspecialchars($user_name); ?>!</span>
                        <a href="logout.php" class="btn-login">Çıkış Yap</a>
                    <?php else: ?>
                        <a href="login.html" class="btn-login">Giriş Yap</a>
                        <a href="register.html" class="btn-signup">Ücretsiz Başla</a>
                    <?php endif; ?>
                </li>
            </ul>

            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <main class="about-page">
        <header class="about-header">
            <h1>🎯 Biz Kimiz?</h1>
            <p>Hayat değişim isteyen insanları güçlendirmek için doğduk.</p>
        </header>

        <section class="about-content" style="max-width: 1200px; margin: 0 auto; padding: 60px 5%;">
            <div class="about-section">
                <h2>Hikayemiz</h2>
                <p>
                    ToDoList, basit ama güçlü bir inançla kuruldu: <strong>Herkes daha verimli, daha minnet bir yaşam yaşayabilir.</strong>
                </p>
                <p>
                    2024'te, dört girişimci bir masanın etrafında toplandı ve şu soruyu sordu: 
                    "Görevleri ve alışkanlıkları yönetmeyi neden bu kadar karmaşık hale getiriyoruz?"
                </p>
                <p>
                    Sonuç? İşte ToDoList - sade, etkili ve herkese açık.
                </p>
            </div>

            <div class="about-mission">
                <div class="mission-item">
                    <span class="mission-icon">🎯</span>
                    <h3>Misyonumuz</h3>
                    <p>İnsanları kendi hedefleriyle tutarlı yaşamaya yardımcı olmak. Duymanız gereken tek şey: "Yapabilirsin!"</p>
                </div>
                <div class="mission-item">
                    <span class="mission-icon">💎</span>
                    <h3>Vizyonumuz</h3>
                    <p>Dünyada en güvenilir ve sevilen görev yönetim platformu olmak.</p>
                </div>
                <div class="mission-item">
                    <span class="mission-icon">🤝</span>
                    <h3>Değerlerimiz</h3>
                    <p>Basitlik, Şeffaflık, ve Topluluk. Bu üç değer her kararımızı yönlendirir.</p>
                </div>
            </div>

            <div class="about-features">
                <h2>Neden ToDoList?</h2>
                <div class="features-list">
                    <div class="feature-item">
                        <span class="check-icon">✅</span>
                        <h4>Sade Tasarım</h4>
                        <p>Gereksiz karmaşalıktan arındırılmış, kullanımı kolay arayüz.</p>
                    </div>
                    <div class="feature-item">
                        <span class="check-icon">⚡</span>
                        <h4>Hızlı ve Güvenilir</h4>
                        <p>Verileri anında senkronize et, hiçbir şey kaybolmayacak.</p>
                    </div>
                    <div class="feature-item">
                        <span class="check-icon">🎯</span>
                        <h4>Hedef Odaklı</h4>
                        <p>Görevler ve alışkanlıkları bir arada yönet, ilerlemeni görselleştir.</p>
                    </div>
                    <div class="feature-item">
                        <span class="check-icon">🔒</span>
                        <h4>Güvenlik</h4>
                        <p>Verileriniz tamamen korunuyor. Gizliliğiniz bizim için önemli.</p>
                    </div>
                    <div class="feature-item">
                        <span class="check-icon">📱</span>
                        <h4>Her Cihazda</h4>
                        <p>Mobil, tablet veya PC - istediğin yerde görevlerini yönet.</p>
                    </div>
                    <div class="feature-item">
                        <span class="check-icon">🎁</span>
                        <h4>Ücretsiz</h4>
                        <p>Tüm temel özellikler tamamen ücretsiz. Hiç gizli ücret yok!</p>
                    </div>
                </div>
            </div>

            <div class="about-team">
                <h2>Kurucu Takım</h2>
                <p>ToDoList'i hayata geçiren tutkulu insanlar:</p>
                <div class="team-grid">
                    <div class="team-member">
                        <div class="member-avatar">👨‍💼</div>
                        <h4>Ali Kara</h4>
                        <p class="team-member-title">Kurucu & CEO</p>
                        <p class="member-bio">5+ yıl startup deneyimi. Üretkenlik ve teknoloji aşığı.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-avatar">👩‍💻</div>
                        <h4>Zeynep Yılmaz</h4>
                        <p class="team-member-title">CTO & Geliştirici</p>
                        <p class="member-bio">Full-stack developer. Temiz kod ve iyi UX tutkunu.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-avatar">👨‍🎨</div>
                        <h4>Murat Demir</h4>
                        <p class="team-member-title">Tasarımcı</p>
                        <p class="member-bio">UX/UI uzmanı. Basit ve güzel tasarıma inanıyor.</p>
                    </div>
                    <div class="team-member">
                        <div class="member-avatar">📊</div>
                        <h4>Ayşe Gün</h4>
                        <p class="team-member-title">Pazarlama Müdürü</p>
                        <p class="member-bio">İletişim uzmanı. Topluluk kurma tutkunu.</p>
                    </div>
                </div>
            </div>

            <div class="about-cta">
                <h2>Bize Katıl!</h2>
                <p>Binlerce insan zaten ToDoList'i kullanarak hayatlarını düzenliyor. Sırada sen var!</p>
                <div class="cta-buttons">
                    <a href="register.html" class="btn-primary">Hemen Kayıt Ol</a>
                    <a href="login.html" class="btn-secondary">Giriş Yap</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <a href="index.php" class="logo">To<span>Do</span>List</a>
                <p>Görevlerinizi organize edin, hayatınızı kolaylaştırın.</p>
            </div>
            <div class="footer-links">
                <h4>Hızlı Bağlantılar</h4>
                <ul>
                    <li><a href="index.php">Anasayfa</a></li>
                    <li><a href="features.php">Özellikler</a></li>
                    <li><a href="about.php">Hakkımızda</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h4>Bizi Takip Edin</h4>
                <div class="social-icons">
                    <span>🐦 Twitter</span>
                    <span>🐙 GitHub</span>
                    <span>💼 LinkedIn</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 ToDoList. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>
</html>

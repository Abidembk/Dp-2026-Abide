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
    <title>Özellikler - ToDoList</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span class="logo-icon">🎯</span> To<span>Do</span>List
            </a>

            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Ana Sayfa</a></li>
                <li><a href="features.php" class="nav-link active">Özellikler</a></li>
                <li><a href="about.php" class="nav-link">Hakkımızda</a></li>
                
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

    <main class="features-page">
        <header class="features-header">
            <span class="badge">🚀 Neler Sunuyoruz?</span>
            <h1>Üretkenliğinizi Artıracak Özellikler</h1>
            <p>Hayatınızı düzene sokmak için ihtiyacınız olan tüm araçlar burada.</p>
        </header>

        <section class="features-categories" style="max-width: 1200px; margin: 0 auto; padding: 0 5%;">
            <!-- Panelim Features -->
            <article class="feature-category">
                <div class="category-icon">📊</div>
                <h2>Panelim - Genel Bakış</h2>
                <p class="category-desc">Tüm verilerin bir bakışta görünmesini sağlar. Hayatınızın kontrolünü elinize alın.</p>
                
                <div class="features-grid">
                    <div class="feature-item">
                        <span class="feature-emoji">📈</span>
                        <h3>İstatistikler</h3>
                        <p>Toplam görevler, tamamlananlar ve aktif alışkanlıkları canlı olarak takip edin.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">📊</span>
                        <h3>İlerleme Çubuğu</h3>
                        <p>Hedefinize ne kadar yakın olduğunuzu görselleştirin. Motivasyon için perfect!</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">📅</span>
                        <h3>Bu Hafta Görünümü</h3>
                        <p>Bugün ve bu hafta yapılacak görevleri özel bir bölümde takip edin.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">⚙️</span>
                        <h3>Hızlı Ayarlar</h3>
                        <p>Profil düzenle, ayarları yönet - hepsi panelin kenarında.</p>
                    </div>
                </div>
            </article>

            <!-- Görevlerim Features -->
            <article class="feature-category">
                <div class="category-icon">✓</div>
                <h2>Görevlerim - Yönetim</h2>
                <p class="category-desc">Görevlerinizi organize edin, öncelendirin ve başarıyla tamamlayın.</p>
                
                <div class="features-grid">
                    <div class="feature-item">
                        <span class="feature-emoji">➕</span>
                        <h3>Hızlı Görev Ekleme</h3>
                        <p>Detaylı açıklama veya sadece başlık - adımınızı hızlı tutun.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">🎯</span>
                        <h3>Öncelik Seviyeleri</h3>
                        <p>Düşük, orta, yüksek olarak sınıflandırın. Önemli şeyler öne gelsin.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">📅</span>
                        <h3>Tarih Belirleme</h3>
                        <p>Son teslim tarihini atayın ve hiçbir deadline'ı kaçırmayın.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">🔍</span>
                        <h3>Akıllı Filtreleme</h3>
                        <p>Yapılacak olanları, tamamlananları veya yüksek öncelikli olanları filtreleyin.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">✏️</span>
                        <h3>Kolay Düzenleme</h3>
                        <p>Herhangi bir zamanında görev açıklamasını veya tarihini değiştirin.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">🗑️</span>
                        <h3>Temiz Silme</h3>
                        <p>Tamamlanan veya gereksiz görevleri bir klikle silin.</p>
                    </div>
                </div>
            </article>

            <!-- Alışkanlıklarım Features -->
            <article class="feature-category">
                <div class="category-icon">🔥</div>
                <h2>Alışkanlıklarım - Streak Takibi</h2>
                <p class="category-desc">Her gün yeni alışkanlıklar kazanın. Streakınızı arttırın, motivasyonunuzu yükseltin.</p>
                
                <div class="features-grid">
                    <div class="feature-item">
                        <span class="feature-emoji">🔥</span>
                        <h3>Streak Sistemi</h3>
                        <p>Her gün yeni alışkanlığı tamamladığınızda streakınız artar. Kaç gün devam edebilirsiniz?</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">📚</span>
                        <h3>Kategorilere Bölme</h3>
                        <p>Sağlık, öğrenme, iş, kişisel, sosyal - alışkanlıklarınızı organize edin.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">📊</span>
                        <h3>Sıklık Seçenekleri</h3>
                        <p>Günlük, haftalık veya aylık - kendi ritminizi belirleyin.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">🎯</span>
                        <h3>İstatistikler</h3>
                        <p>Toplam alışkanlık, aktif olanlar ve en yüksek streak sayılarını görün.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">💪</span>
                        <h3>Motivasyon Kartları</h3>
                        <p>Başarılarınızı göz önüne alın ve ilham alın. Senin de yapabilirsin!</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">📱</span>
                        <h3>Anında Güncelleme</h3>
                        <p>Bugün yaptın mı? Bir klikle streakını artır.</p>
                    </div>
                </div>
            </article>

            <!-- Genel Features -->
            <article class="feature-category">
                <div class="category-icon">⭐</div>
                <h2>Genel Özellikler</h2>
                <p class="category-desc">Tüm sayfaları güçlü, her zaman mevcut araçlar destekler.</p>
                
                <div class="features-grid">
                    <div class="feature-item">
                        <span class="feature-emoji">🔐</span>
                        <h3>Güvenlik</h3>
                        <p>Verileriniz şifrelenmiş, güvenli sunucularımızda korunuyor.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">☁️</span>
                        <h3>Bulut Senkronizasyonu</h3>
                        <p>PC'de ekle, telefonda gör. Her cihaz otomatik senkronize olur.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">📱</span>
                        <h3>Responsive Tasarım</h3>
                        <p>Mobil, tablet veya masaüstü - her yerde mükemmel görünüm.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">⚡</span>
                        <h3>Yüksek Hız</h3>
                        <p>Hiç beklemeyin. Sayfalar flaş gibi yüklenir.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">🎨</span>
                        <h3>Modern Tasarım</h3>
                        <p>Temiz, güzel ve kullanışlı arayüz.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-emoji">🔔</span>
                        <h3>Bildirimler</h3>
                        <p>Önemli görevler veya alışkanlıkları hatırlamayı unutmayın.</p>
                    </div>
                </div>
            </article>
        </section>

        <!-- CTA Section -->
        <section class="features-cta">
            <h2>Hazır mısın?</h2>
            <p>Tüm bu özellikleri kendi göz üzerinde görmek için şimdi kaydol!</p>
            <div class="cta-buttons">
                <a href="register.html" class="btn-primary">Ücretsiz Başla</a>
                <a href="login.html" class="btn-secondary">Giriş Yap</a>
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

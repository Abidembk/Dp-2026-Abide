# 🚀 ToDoList - Hızlı Kurulum Rehberi

## 📌 Oluşturulan Dosyalar

### Backend (PHP)
✅ `config.php` - Veritabanı bağlantısı  
✅ `register.php` - Kayıt sistemi  
✅ `login.php` - Giriş sistemi  
✅ `logout.php` - Çıkış sistemi  
✅ `database.sql` - Veritabanı şeması  

### Frontend (HTML/CSS/JS)
✅ `index.html` - Ana sayfa  
✅ `login.html` - Giriş sayfası (form güncellendi)  
✅ `register.html` - Kayıt sayfası (form güncellendi)  
✅ `dashboard.html` - Kullanıcı paneli  
✅ `auth.js` - Form işlemleri  
✅ `dashboard.js` - Panel işlemleri  
✅ `style.css` - Tasarım dosyası (CSS güncellendi)  

---

## ⚙️ Adım Adım Kurulum

### 1️⃣ **XAMPP/WAMP Kurulumu**

**Windows:**
- https://www.apachefriends.org/ adresinden XAMPP indir
- Kur ve başlat
- Apache ve MySQL'i başlat

**Linux:**
```bash
sudo apt-get install php mysql-server
```

**Mac:**
```bash
brew install php mysql
```

---

### 2️⃣ **Veritabanı Oluşturma**

#### **Seçenek A - phpMyAdmin (Kolay)**
1. Tarayıcıda `http://localhost/phpmyadmin` aç
2. Sol taraftan **"Yeni"** ya tıkla
3. **SQL** sekmesine git
4. `database.sql` dosyasının tüm içeriğini kopyala
5. Yapıştır ve **Çalıştır**'a tıkla ✅

#### **Seçenek B - Komut Satırı**
```bash
mysql -u root -p < database.sql
```

---

### 3️⃣ **Dosyaları Sunucuya Koy**

**XAMPP kullanıyorsan:**
```
C:\xampp\htdocs\todolist\
        ├── index.html
        ├── login.html
        ├── register.html
        ├── dashboard.html
        ├── config.php
        ├── register.php
        ├── login.php
        ├── logout.php
        ├── auth.js
        ├── dashboard.js
        ├── script.js
        └── style.css
```

---

### 4️⃣ **Tarayıcıda Test Et**

```
http://localhost/todolist/
```

**Giriş yap butonuna tıkla → Kayıt Ol sayfasına git → Kayıt ol → Başarılı! ✅**

---

## 🔧 Veritabanı Ayarlarını Özelleştir

`config.php` dosyasını aç ve değiştir:

```php
define('DB_HOST', 'localhost');      // Veritabanı sunucusu
define('DB_USER', 'root');           // MySQL kullanıcı adı
define('DB_PASS', '');               // MySQL şifresi (boş bırakabilirsin)
define('DB_NAME', 'todolist_db');    // Veritabanı adı
```

---

## ✅ Çalışan Özellikleri

| Özellik | Durum | Açıklama |
|---------|-------|----------|
| Kullanıcı Kayıt | ✅ | E-posta, ad soyad, şifre |
| Kullanıcı Giriş | ✅ | Session yönetimi |
| Görev Ekleme | ✅ | Basit görev ekle |
| Görev Tamamlama | ✅ | Checkbox ile işaretle |
| Görev Silme | ✅ | Sil butonu |
| Kullanıcı Paneli | ✅ | Dashboard |
| Çıkış Yapma | ✅ | Session silme |
| Form Doğrulama | ✅ | Client ve Server tarafı |
| Şifre Şifreleme | ✅ | Password hashing kullanıyor |
| Hata Mesajları | ✅ | JSON yanıtları |

---

## 🧪 Test Verileri

### Kayıt Test Etme
- **Ad Soyad:** Test Kullanıcı
- **E-Posta:** test@example.com
- **Şifre:** 123456
- **Şifre Tekrar:** 123456
- **Sonuç:** ✅ Başarılı

### Giriş Test Etme
- **E-Posta:** test@example.com
- **Şifre:** 123456
- **Sonuç:** ✅ Başarılı → Dashboard'a yönlendir

---

## 🔒 Güvenlik Uyarıları

⚠️ **ÜRETİM ORTAMINA TAŞTIRMADAN ÖNCE:**

1. `config.php`'de MySQL şifresi ayarla
2. `register.php` ve `login.php`'de CSRF protection ekle
3. HTTPS kullan (SSL sertifikası)
4. Şifreleri daha güçlü hale getir
5. Rate limiting ekle
6. SQL Injection koruması kontrol et (Prepared statements ✅)

---

## 📊 Veritabanı Şeması

### users (Kullanıcılar)
```
id | fullname | email | password | created_at | updated_at
1  | Test K.  | test@.. | hash.. | NOW | NOW
```

### todos (Görevler)
```
id | user_id | title | completed | priority | due_date
1  | 1       | Spor  | 0         | orta     | NULL
```

### habits (Alışkanlıklar)
```
id | user_id | name | frequency | streak
1  | 1       | Okuma| günlük    | 5
```

---

## 🎯 Sonraki Adımlar

- [ ] API endpoints oluşturma
- [ ] Görevleri veritabanında sakla
- [ ] Alışkanlık takip sistemi
- [ ] Mobil responsive tasarım
- [ ] Cache mekanizması
- [ ] Email doğrulama
- [ ] İyileştirilmiş hata ayıklama

---

## ❓ Sık Sorulan Sorular

**S: Veritabanını nasıl kontrol ederim?**  
C: phpMyAdmin'i aç → `http://localhost/phpmyadmin` → todolist_db

**S: Şifreyi unuttum?**  
C: Veritabanında users tablosundan sil ve yeniden kayıt ol

**S: Başka bilgisayarda çalışır mı?**  
C: Evet, ama `config.php`'de HOST IP adresiyle değiştir

**S: Üretimde kullanabilir miyim?**  
C: Hayır, test amaçlıdır. Güvenlik iyileştirmesi gerekir.

---

**Başari dileriz! 🎉**

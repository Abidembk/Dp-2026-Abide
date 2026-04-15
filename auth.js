// Login formunu işle
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleLogin();
        });
    }
    
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleRegister();
        });
    }
});

// Login işlemi
function handleLogin() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);
    
    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP error, status = ' + response.status);
        }
        return response.text();
    })
    .then(text => {
        try {
            const data = JSON.parse(text);
            showMessage(data.message, data.success);
            if (data.success) {
                // Kullanıcı bilgilerini localStorage ve sessionStorage'a kaydet
                localStorage.setItem('user_id', data.user_id);
                localStorage.setItem('user_name', data.user_name);
                localStorage.setItem('user_email', data.user_email);
                
                sessionStorage.setItem('user_id', data.user_id);
                sessionStorage.setItem('user_name', data.user_name);
                sessionStorage.setItem('user_email', data.user_email);
                
                setTimeout(() => {
                    window.location.href = 'dashboard.html';
                }, 1000);
            }
        } catch (e) {
            console.error('JSON Parse Error:', e);
            console.error('Response was:', text);
            showMessage('Sunucu hatası! Lütfen sistem yöneticisine başvurun.', false);
        }
    })
    .catch(error => {
        console.error('Hata:', error);
        showMessage('Bağlantı hatası! Lütfen tekrar deneyin.', false);
    });
}

// Register işlemi
function handleRegister() {
    const fullname = document.getElementById('fullname').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password').value;
    
    console.log('Form veriler:', {fullname, email}); // Debug
    
    const formData = new FormData();
    formData.append('fullname', fullname);
    formData.append('email', email);
    formData.append('password', password);
    formData.append('confirm_password', confirmPassword);
    
    console.log('Register.php\'ye istek gönderiliyor...'); // Debug
    
    fetch('register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response alındı:', response.status); // Debug
        if (!response.ok) {
            throw new Error('HTTP error, status = ' + response.status);
        }
        return response.text();
    })
    .then(text => {
        console.log('Response text:', text); // Debug
        try {
            const data = JSON.parse(text);
            console.log('JSON parse başarılı:', data); // Debug
            showMessage(data.message, data.success);
            if (data.success) {
                setTimeout(() => {
                    window.location.href = 'login.html';
                }, 1500);
            }
        } catch (e) {
            console.error('JSON Parse Error:', e);
            console.error('Response was:', text);
            showMessage('Sunucu hatası! Lütfen konsolu kontrol et (F12).', false);
        }
    })
    .catch(error => {
        console.error('Fetch Hata:', error); // Debug
        console.error('Hata detayı:', error.message); // Debug
        showMessage('Bağlantı hatası! Register.php\'ye ulaşılamıyor. Lütfen konsoldan hata detaylarını kontrol et (F12).', false);
    });
}

// Mesaj göster
function showMessage(message, isSuccess) {
    // Eski mesajı kaldır
    const oldMessage = document.querySelector('.alert-message');
    if (oldMessage) {
        oldMessage.remove();
    }
    
    // Yeni mesaj oluştur
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert-message ${isSuccess ? 'success' : 'error'}`;
    messageDiv.textContent = message;
    
    // Formun üstüne ekle
    const loginCard = document.querySelector('.login-card');
    loginCard.insertBefore(messageDiv, loginCard.firstChild);
    
    // 3 saniye sonra kaldır
    setTimeout(() => {
        messageDiv.remove();
    }, 3000);
}

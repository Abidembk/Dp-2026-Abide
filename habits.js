// Alışkanlıklar sayfası JavaScript
const categoryIcons = {
    'sağlık': '🏃',
    'öğrenme': '📚',
    'iş': '💼',
    'kişisel': '👤',
    'sosyal': '👥'
};

const frequencyText = {
    'günlük': 'Günlük',
    'haftalık': 'Haftalık',
    'aylık': 'Aylık'
};

document.addEventListener('DOMContentLoaded', function() {
    setupLogout();
    displayHabits();
});

// Çıkış yap fonksiyonu
function setupLogout() {
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
    }
}

function logout() {
    localStorage.removeItem('user_name');
    localStorage.removeItem('user_id');
    
    fetch('logout.php', {
        method: 'POST'
    })
    .then(() => {
        window.location.href = 'login.html';
    })
    .catch(() => {
        window.location.href = 'login.html';
    });
}

// Yeni alışkanlık ekle
function addNewHabit() {
    const name = document.getElementById('habitName').value.trim();
    const desc = document.getElementById('habitDesc').value.trim();
    const category = document.getElementById('habitCategory').value;
    const frequency = document.getElementById('habitFrequency').value;

    if (!name) {
        alert('Lütfen alışkanlığın adını girin!');
        return;
    }

    const habits = JSON.parse(localStorage.getItem('habits')) || [];
    
    const newHabit = {
        id: Date.now(),
        name: name,
        description: desc,
        category: category,
        frequency: frequency,
        streak: 0,
        lastCompleted: null,
        createdAt: new Date().toISOString()
    };

    habits.push(newHabit);
    localStorage.setItem('habits', JSON.stringify(habits));

    // Formu temizle
    document.getElementById('habitName').value = '';
    document.getElementById('habitDesc').value = '';
    document.getElementById('habitCategory').value = 'öğrenme';
    document.getElementById('habitFrequency').value = 'günlük';

    displayHabits();
}

// Alışkanlıkları göster
function displayHabits() {
    const habits = JSON.parse(localStorage.getItem('habits')) || [];
    const container = document.getElementById('habitsList');

    updateStats(habits);

    if (habits.length === 0) {
        container.innerHTML = '<div class="empty-state">Henüz alışkanlık eklenmemiş. Başlayalım! 🚀</div>';
        return;
    }

    container.innerHTML = '';
    
    habits.forEach(habit => {
        const habitEl = document.createElement('div');
        habitEl.className = 'habit-card';
        
        const icon = categoryIcons[habit.category] || '⭐';
        const freq = frequencyText[habit.frequency] || habit.frequency;

        habitEl.innerHTML = `
            <div class="habit-card-header">
                <div class="habit-title-section">
                    <h3 class="habit-title">${icon} ${habit.name}</h3>
                    <span class="habit-frequency">${freq}</span>
                </div>
                <div class="habit-streak-badge">
                    <span class="fire-emoji">🔥</span>
                    <span class="streak-number">${habit.streak}</span>
                </div>
            </div>

            ${habit.description ? `<p class="habit-description">${habit.description}</p>` : ''}

            <div class="habit-actions-bar">
                <button class="btn-complete" onclick="completeHabit(${habit.id})">✅ Bugün Yap</button>
                <button class="btn-edit-habit" onclick="editHabit(${habit.id})">✏️ Düzenle</button>
                <button class="btn-delete-habit" onclick="deleteHabit(${habit.id})">🗑️ Sil</button>
            </div>
        `;
        
        container.appendChild(habitEl);
    });
}

// Alışkanlığı tamamla (streak arttır)
function completeHabit(habitId) {
    const habits = JSON.parse(localStorage.getItem('habits')) || [];
    const habit = habits.find(h => h.id === habitId);
    
    if (habit) {
        const today = new Date().toISOString().split('T')[0];
        const lastCompleted = habit.lastCompleted ? habit.lastCompleted.split('T')[0] : null;
        
        // Eğer bugün zaten yapıldıysa, uyar
        if (lastCompleted === today) {
            alert('Bu alışkanlığı bugün zaten tamamladınız! ✨');
            return;
        }

        habit.streak += 1;
        habit.lastCompleted = new Date().toISOString();
        
        localStorage.setItem('habits', JSON.stringify(habits));
        
        // Başarı mesajı göster
        alert(`🎉 Harika! Streakınız: ${habit.streak}`);
        
        displayHabits();
    }
}

// Alışkanlığı sil
function deleteHabit(habitId) {
    if (confirm('Bu alışkanlığı silmek istediğinize emin misiniz?')) {
        let habits = JSON.parse(localStorage.getItem('habits')) || [];
        habits = habits.filter(h => h.id !== habitId);
        localStorage.setItem('habits', JSON.stringify(habits));
        displayHabits();
    }
}

// Alışkanlığı düzenle
function editHabit(habitId) {
    const habits = JSON.parse(localStorage.getItem('habits')) || [];
    const habit = habits.find(h => h.id === habitId);
    
    if (habit) {
        const newName = prompt('Alışkanlığın adını düzenle:', habit.name);
        if (newName && newName.trim()) {
            habit.name = newName.trim();
            localStorage.setItem('habits', JSON.stringify(habits));
            displayHabits();
        }
    }
}

// İstatistikleri güncelle
function updateStats(habits) {
    const total = habits.length;
    const longestStreak = habits.length > 0 ? Math.max(...habits.map(h => h.streak)) : 0;
    const active = habits.filter(h => h.streak > 0).length;

    document.getElementById('totalHabits').textContent = total;
    document.getElementById('activeHabits').textContent = active;
    document.getElementById('longestStreak').textContent = longestStreak;
}

// Sayfa açıldığında alışkanlıkları yükle
window.addEventListener('load', displayHabits);

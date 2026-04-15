// Dashboard başlatıldığında kontrol et
document.addEventListener('DOMContentLoaded', function() {
    checkSession();
    fetchUserData();
    setupLogout();
    setupEnterKey();
    setInterval(refreshData, 30000); // Her 30 saniyede güncelle
});

// Session kontrolü
function checkSession() {
    fetch('check_session.php')
        .then(res => res.json())
        .then(data => {
            if (!data.logged_in) {
                window.location.href = 'login.html';
            }
        })
        .catch(() => window.location.href = 'login.html');
}

// Kullanıcı verilerini al
function fetchUserData() {
    const userName = sessionStorage.getItem('user_name') || 'Kullanıcı';
    document.getElementById('userName').textContent = userName;
    
    // Görevleri ve alışkanlıkları yükle
    loadTodos();
    loadHabits();
}

// Görevleri veritabanından al
function loadTodos() {
    fetch('get_todos.php')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                displayTodos(data.todos);
            }
        })
        .catch(err => console.error('Görev yükleme hatası:', err));
}

// Alışkanlıkları veritabanından al
function loadHabits() {
    fetch('get_habits.php')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateHabitsStats(data.habits);
            }
        })
        .catch(err => console.error('Alışkanlık yükleme hatası:', err));
}

// Görevleri göster
function displayTodos(todos) {
    const todoList = document.getElementById('todoList');
    
    if (!todos || todos.length === 0) {
        todoList.innerHTML = '<li class="empty-state">Henüz görev eklenmemiş. Başlamaya hazır mısın? 🚀</li>';
        updateStats(todos);
        return;
    }
    
    todoList.innerHTML = '';
    todos.forEach((todo) => {
        const li = document.createElement('li');
        li.className = `task-item ${todo.completed ? 'completed' : ''}`;
        li.innerHTML = `
            <div class="task-info">
                <input type="checkbox" class="task-check" ${todo.completed ? 'checked' : ''} 
                       onchange="toggleTodoDb(${todo.id})">
                <span>${todo.title}</span>
            </div>
            <button class="btn-delete" onclick="deleteTodoDb(${todo.id})">Sil</button>
        `;
        todoList.appendChild(li);
    });
    
    updateStats(todos);
}

// Alışkanlık istatistiklerini güncelle
function updateHabitsStats(habits) {
    const activeHabits = habits.filter(h => h.streak > 0).length;
    document.getElementById('activeHabits').textContent = activeHabits;
}

// Yeni görev ekle (veritabanına)
function addTodo() {
    const input = document.getElementById('todoInput');
    const title = input.value.trim();
    
    if (!title) {
        alert('Lütfen görev başlığı giriniz!');
        return;
    }
    
    const formData = new FormData();
    formData.append('title', title);
    formData.append('description', '');
    formData.append('priority', 'orta');
    
    fetch('add_todo.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            loadTodos();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(err => alert('Görev eklerken hata: ' + err));
}

// Görevi tamamla (veritabanında)
function toggleTodoDb(todoId) {
    const formData = new FormData();
    formData.append('id', todoId);
    
    fetch('toggle_todo.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            loadTodos();
        }
    })
    .catch(err => console.error('Hata:', err));
}

// Görevi sil (veritabanında)
function deleteTodoDb(todoId) {
    if (confirm('Bu görevi silmek istediğinize emin misiniz?')) {
        const formData = new FormData();
        formData.append('id', todoId);
        
        fetch('delete_todo.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                loadTodos();
            }
        })
        .catch(err => console.error('Hata:', err));
    }
}

// İstatistikleri güncelle
function updateStats(todos) {
    if (!todos) return;
    
    const completed = todos.filter(t => t.completed).length;
    
    document.getElementById('totalTodos').textContent = todos.length;
    document.getElementById('completedTodos').textContent = completed;
    
    // Progress bar
    const percentage = todos.length > 0 ? Math.round((completed / todos.length) * 100) : 0;
    document.getElementById('progressBar').style.width = percentage + '%';
    document.getElementById('progressText').textContent = percentage + '% tamamlandı';
    
    // Bugünün görevleri
    const today = new Date().toISOString().split('T')[0];
    const todayTodos = todos.filter(t => {
        return t.due_date && t.due_date.startsWith(today);
    }).length;
    document.getElementById('todayCount').textContent = todayTodos;
    
    // Bu haftanın görevleri
    const weekTodos = todos.filter(t => {
        if (!t.due_date) return false;
        const diff = new Date(t.due_date) - new Date(today);
        return diff >= 0 && diff <= 7 * 24 * 60 * 60 * 1000;
    }).length;
    document.getElementById('weekCount').textContent = weekTodos;
}

// Çıkış yap
function setupLogout() {
    const logoutButtons = document.querySelectorAll('#logoutBtn, #logoutBtnSidebar');
    logoutButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
    });
}

function logout() {
    fetch('logout.php', {
        method: 'POST'
    })
    .then(() => {
        sessionStorage.removeItem('user_name');
        sessionStorage.removeItem('user_id');
        window.location.href = 'login.html';
    })
    .catch(() => {
        window.location.href = 'login.html';
    });
}

// Veri yenile
function refreshData() {
    loadTodos();
    loadHabits();
}

// Enter tuşu ile görev ekle
function setupEnterKey() {
    const input = document.getElementById('todoInput');
    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                addTodo();
            }
        });
    }
}

setupEnterKey();

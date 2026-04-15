// Görevler sayfası JavaScript
let currentFilter = 'all';

document.addEventListener('DOMContentLoaded', function() {
    setupLogout();
    displayTasks();
    setupEventListeners();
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

// Enter tuşu ile görev eklememek için event listener
function setupEventListeners() {
    const titleInput = document.getElementById('taskTitle');
    if (titleInput) {
        titleInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('taskDesc').focus();
            }
        });
    }
}

// Yeni görev ekle
function addNewTask() {
    const title = document.getElementById('taskTitle').value.trim();
    const desc = document.getElementById('taskDesc').value.trim();
    const priority = document.getElementById('taskPriority').value;
    const dueDate = document.getElementById('taskDueDate').value;

    if (!title) {
        alert('Lütfen görev başlığı girin!');
        return;
    }

    const tasks = JSON.parse(localStorage.getItem('todos')) || [];
    
    const newTask = {
        id: Date.now(),
        title: title,
        description: desc,
        priority: priority,
        dueDate: dueDate,
        completed: false,
        createdAt: new Date().toISOString()
    };

    tasks.push(newTask);
    localStorage.setItem('todos', JSON.stringify(tasks));

    // Formu temizle
    document.getElementById('taskTitle').value = '';
    document.getElementById('taskDesc').value = '';
    document.getElementById('taskPriority').value = 'orta';
    document.getElementById('taskDueDate').value = '';

    displayTasks();
}

// Görevleri filtrele ve göster
function displayTasks() {
    const tasks = JSON.parse(localStorage.getItem('todos')) || [];
    const container = document.getElementById('tasksList');

    let filteredTasks = tasks;

    switch(currentFilter) {
        case 'active':
            filteredTasks = tasks.filter(t => !t.completed);
            break;
        case 'completed':
            filteredTasks = tasks.filter(t => t.completed);
            break;
        case 'high':
            filteredTasks = tasks.filter(t => t.priority === 'yüksek' && !t.completed);
            break;
    }

    if (filteredTasks.length === 0) {
        container.innerHTML = '<div class="empty-state">Bu kategoride görev yok 📭</div>';
        return;
    }

    container.innerHTML = '';
    
    filteredTasks.forEach(task => {
        const taskEl = document.createElement('div');
        taskEl.className = `task-card ${task.completed ? 'completed' : ''} priority-${task.priority}`;
        
        const priorityEmoji = task.priority === 'düşük' ? '🟢' : task.priority === 'orta' ? '🟡' : '🔴';
        const dueDateDisplay = task.dueDate ? new Date(task.dueDate).toLocaleDateString('tr-TR') : 'Tarih yok';

        taskEl.innerHTML = `
            <div class="task-card-content">
                <div class="task-checkbox">
                    <input type="checkbox" ${task.completed ? 'checked' : ''} 
                           onchange="toggleTask(${task.id})">
                </div>
                <div class="task-details">
                    <div class="task-title ${task.completed ? 'completed' : ''}">${task.title}</div>
                    ${task.description ? `<div class="task-description">${task.description}</div>` : ''}
                    <div class="task-meta">
                        <span class="priority-badge">${priorityEmoji} ${task.priority}</span>
                        <span class="due-date">📅 ${dueDateDisplay}</span>
                    </div>
                </div>
            </div>
            <div class="task-actions">
                <button class="btn-edit" onclick="editTask(${task.id})">✏️ Düzenle</button>
                <button class="btn-delete-task" onclick="deleteTask(${task.id})">🗑️ Sil</button>
            </div>
        `;
        
        container.appendChild(taskEl);
    });
}

// Görevi tamamla
function toggleTask(taskId) {
    const tasks = JSON.parse(localStorage.getItem('todos')) || [];
    const task = tasks.find(t => t.id === taskId);
    
    if (task) {
        task.completed = !task.completed;
        localStorage.setItem('todos', JSON.stringify(tasks));
        displayTasks();
    }
}

// Görevi sil
function deleteTask(taskId) {
    if (confirm('Bu görevi silmek istediğinize emin misiniz?')) {
        let tasks = JSON.parse(localStorage.getItem('todos')) || [];
        tasks = tasks.filter(t => t.id !== taskId);
        localStorage.setItem('todos', JSON.stringify(tasks));
        displayTasks();
    }
}

// Görevi düzenle (basit version)
function editTask(taskId) {
    const tasks = JSON.parse(localStorage.getItem('todos')) || [];
    const task = tasks.find(t => t.id === taskId);
    
    if (task) {
        const newTitle = prompt('Görev başlığını düzenle:', task.title);
        if (newTitle && newTitle.trim()) {
            task.title = newTitle.trim();
            localStorage.setItem('todos', JSON.stringify(tasks));
            displayTasks();
        }
    }
}

// Filtreleme işlevi
function filterTasks(filter) {
    currentFilter = filter;
    
    // Aktif butonu güncelle
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    displayTasks();
}

// Sayfa açıldığında görevleri yükle
window.addEventListener('load', displayTasks);

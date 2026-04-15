document.addEventListener('DOMContentLoaded', () => {
    const taskInput = document.getElementById('todo-input');
    const addBtn = document.querySelector('.btn-add');
    const taskList = document.querySelector('.task-list');
    const totalStat = document.querySelectorAll('.stat-num')[0];
    const completedStat = document.querySelectorAll('.stat-num')[1];

    // 1. Verileri LocalStorage'dan yükle
    let tasks = JSON.parse(localStorage.getItem('myTasks')) || [];

    const updateStats = () => {
        totalStat.textContent = tasks.length;
        completedStat.textContent = tasks.filter(t => t.completed).length;
    };

    const saveTasks = () => {
        localStorage.setItem('myTasks', JSON.stringify(tasks));
        updateStats();
    };

    const renderTasks = () => {
        taskList.innerHTML = '';
        tasks.forEach((task, index) => {
            const li = document.createElement('li');
            li.className = `task-item ${task.completed ? 'completed' : ''}`;
            li.innerHTML = `
                <div class="task-info">
                    <input type="checkbox" class="task-check" ${task.completed ? 'checked' : ''}>
                    <span>${task.text}</span>
                </div>
                <button class="btn-delete" data-index="${index}">Sil</button>
            `;
            taskList.appendChild(li);
        });
        updateStats();
    };

    // 2. Yeni Görev Ekleme
    addBtn.addEventListener('click', () => {
        const text = taskInput.value.trim();
        if (text) {
            tasks.push({ text, completed: false });
            taskInput.value = '';
            saveTasks();
            renderTasks();
        }
    });

    // 3. Silme ve Tamamlama İşlemleri (Event Delegation)
    taskList.addEventListener('click', (e) => {
        const index = e.target.getAttribute('data-index');
        
        // Silme butonu
        if (e.target.classList.contains('btn-delete')) {
            tasks.splice(index, 1);
            saveTasks();
            renderTasks();
        }

        // Checkbox (Tamamlama)
        if (e.target.classList.contains('task-check')) {
            const idx = e.target.closest('.task-item').querySelector('.btn-delete').getAttribute('data-index');
            tasks[idx].completed = e.target.checked;
            saveTasks();
            renderTasks();
        }
    });

    // İlk yüklemede listeyi çiz
    renderTasks();
});
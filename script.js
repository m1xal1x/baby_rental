// Глобальные переменные
let currentUser = null;
let items = [];

// Функции для работы с localStorage (вместо реальной БД)
function initStorage() {
    if (!localStorage.getItem('users')) {
        const defaultUsers = [
            {
                id: 1,
                firstName: 'Иван',
                lastName: 'Иванов',
                patronymic: 'Иванович',
                login: 'admin',
                password: 'admin123',
                email: 'admin@example.com',
                role: 'admin'
            },
            {
                id: 2,
                firstName: 'Петр',
                lastName: 'Петров',
                patronymic: 'Петрович',
                login: 'user1',
                password: 'user123',
                email: 'user1@example.com',
                role: 'user'
            }
        ];
        localStorage.setItem('users', JSON.stringify(defaultUsers));
    }
    
    if (!localStorage.getItem('items')) {
        const defaultItems = [
            { id: 1, name: 'Кровать для новорожденного', description: 'Удобная и безопасная кровать для новорожденных с регулируемым дном.', available: true },
            { id: 2, name: 'Манеж детский', description: 'Просторный манеж для безопасного времяпрепровождения ребенка.', available: true },
            { id: 3, name: 'Коляска для новорожденного', description: 'Комфортная коляска с люлькой для новорожденных детей.', available: true },
            { id: 4, name: 'Детская коляска трансформер', description: 'Универсальная коляска, которая растет вместе с вашим ребенком.', available: true },
            { id: 5, name: 'Детская прогулочная коляска', description: 'Легкая и маневренная коляска для прогулок с подросшим ребенком.', available: true },
            { id: 6, name: 'Детская коляска трансформер для близнецов', description: 'Просторная коляска для двух детей с возможностью трансформации.', available: true },
            { id: 7, name: 'Детский стул для кормления ребенка', description: 'Удобный стульчик для кормления с регулируемой высотой и столиком.', available: true },
            { id: 8, name: 'Автолюлька для новорожденного', description: 'Безопасная автолюлька для перевозки новорожденных в автомобиле.', available: true },
            { id: 9, name: 'Автокресло детское для ребенка с 6 месяцев', description: 'Надежное автокресло для детей от 6 месяцев с системой крепления ISOFIX.', available: true }
        ];
        localStorage.setItem('items', JSON.stringify(defaultItems));
    }
    
    if (!localStorage.getItem('rentals')) {
        localStorage.setItem('rentals', JSON.stringify([]));
    }
}

// Функции для работы с данными
function getUsers() {
    return JSON.parse(localStorage.getItem('users')) || [];
}

function saveUsers(users) {
    localStorage.setItem('users', JSON.stringify(users));
}

function getItems() {
    return JSON.parse(localStorage.getItem('items')) || [];
}

function saveItems(items) {
    localStorage.setItem('items', JSON.stringify(items));
}

function getRentals() {
    return JSON.parse(localStorage.getItem('rentals')) || [];
}

function saveRentals(rentals) {
    localStorage.setItem('rentals', JSON.stringify(rentals));
}

// Функции авторизации
function loginUser(login, password) {
    const users = getUsers();
    const user = users.find(u => u.login === login && u.password === password);
    
    if (user) {
        currentUser = user;
        localStorage.setItem('currentUser', JSON.stringify(user));
        return true;
    }
    return false;
}

function registerUser(userData) {
    const users = getUsers();
    
    // Проверка на существующий логин
    if (users.find(u => u.login === userData.login)) {
        return { success: false, message: 'Пользователь с таким логином уже существует' };
    }
    
    // Создание нового пользователя
    const newUser = {
        id: users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1,
        ...userData,
        role: 'user'
    };
    
    users.push(newUser);
    saveUsers(users);
    
    return { success: true, message: 'Регистрация прошла успешно' };
}

function logoutUser() {
    currentUser = null;
    localStorage.removeItem('currentUser');
    window.location.href = 'index.html';
}

// Валидация форм
function validateLoginForm(login, password) {
    const errors = {};
    
    if (!login.trim()) {
        errors.login = 'Введите логин';
    }
    
    if (!password) {
        errors.password = 'Введите пароль';
    }
    
    return errors;
}

function validateRegisterForm(formData) {
    const errors = {};
    
    if (!formData.firstName.trim()) {
        errors.firstName = 'Введите имя';
    }
    
    if (!formData.lastName.trim()) {
        errors.lastName = 'Введите фамилию';
    }
    
    if (!formData.login.trim()) {
        errors.login = 'Введите логин';
    }
    
    if (!formData.password) {
        errors.password = 'Введите пароль';
    } else if (formData.password.length < 6) {
        errors.password = 'Пароль должен содержать не менее 6 символов';
    }
    
    if (!formData.email.trim()) {
        errors.email = 'Введите email';
    } else if (!/\S+@\S+\.\S+/.test(formData.email)) {
        errors.email = 'Введите корректный email';
    }
    
    return errors;
}

// Функции для работы с товарами
function rentItem(itemId) {
    if (!currentUser) return false;
    
    const items = getItems();
    const item = items.find(i => i.id === itemId);
    
    if (!item || !item.available) return false;
    
    // Обновляем доступность товара
    item.available = false;
    saveItems(items);
    
    // Создаем запись о прокате
    const rentals = getRentals();
    const rentalDate = new Date();
    const returnDate = new Date();
    returnDate.setFullYear(returnDate.getFullYear() + 1);
    
    const newRental = {
        id: rentals.length > 0 ? Math.max(...rentals.map(r => r.id)) + 1 : 1,
        userId: currentUser.id,
        itemId: itemId,
        rentalDate: rentalDate.toISOString().split('T')[0],
        returnDate: returnDate.toISOString().split('T')[0],
        status: 'active'
    };
    
    rentals.push(newRental);
    saveRentals(rentals);
    
    return true;
}

function getUserRentals(userId) {
    const rentals = getRentals();
    const items = getItems();
    
    return rentals
        .filter(r => r.userId === userId && r.status === 'active')
        .map(rental => {
            const item = items.find(i => i.id === rental.itemId);
            return {
                ...rental,
                itemName: item ? item.name : 'Неизвестный предмет'
            };
        });
}

// Функции для админ-панели
function addItem(name, description) {
    const items = getItems();
    const newItem = {
        id: items.length > 0 ? Math.max(...items.map(i => i.id)) + 1 : 1,
        name,
        description,
        available: true
    };
    
    items.push(newItem);
    saveItems(items);
    return newItem;
}

function updateItem(itemId, name, description) {
    const items = getItems();
    const itemIndex = items.findIndex(i => i.id === itemId);
    
    if (itemIndex !== -1) {
        items[itemIndex].name = name;
        items[itemIndex].description = description;
        saveItems(items);
        return true;
    }
    
    return false;
}

function deleteItem(itemId) {
    const items = getItems();
    const itemIndex = items.findIndex(i => i.id === itemId);
    
    if (itemIndex !== -1) {
        items.splice(itemIndex, 1);
        saveItems(items);
        return true;
    }
    
    return false;
}

// Вспомогательные функции
function showNotification(message, isSuccess = true) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.style.backgroundColor = isSuccess ? '#16a34a' : '#dc2626';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function formatDate(dateString) {
    const options = { day: '2-digit', month: '2-digit', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('ru-RU', options);
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    initStorage();
    
    // Проверка авторизации
    const savedUser = localStorage.getItem('currentUser');
    if (savedUser) {
        currentUser = JSON.parse(savedUser);
    }
    
    // Обработка формы входа
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const login = document.getElementById('login').value;
            const password = document.getElementById('password').value;
            
            // Валидация
            const errors = validateLoginForm(login, password);
            
            // Очистка предыдущих ошибок
            document.querySelectorAll('.error-message').forEach(el => {
                el.textContent = '';
            });
            
            // Отображение ошибок
            let hasErrors = false;
            for (const field in errors) {
                document.getElementById(field + 'Error').textContent = errors[field];
                hasErrors = true;
            }
            
            if (hasErrors) return;
            
            // Попытка входа
            if (loginUser(login, password)) {
                window.location.href = 'catalog.html';
            } else {
                document.getElementById('passwordError').textContent = 'Неверный логин или пароль';
            }
        });
    }
    
    // Обработка формы регистрации
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                firstName: document.getElementById('firstName').value,
                lastName: document.getElementById('lastName').value,
                patronymic: document.getElementById('patronymic').value,
                login: document.getElementById('login').value,
                password: document.getElementById('password').value,
                email: document.getElementById('email').value
            };
            
            // Валидация
            const errors = validateRegisterForm(formData);
            
            // Очистка предыдущих ошибок
            document.querySelectorAll('.error-message').forEach(el => {
                el.textContent = '';
            });
            
            // Отображение ошибок
            let hasErrors = false;
            for (const field in errors) {
                document.getElementById(field + 'Error').textContent = errors[field];
                hasErrors = true;
            }
            
            if (hasErrors) return;
            
            // Регистрация
            const result = registerUser(formData);
            if (result.success) {
                showNotification(result.message);
                setTimeout(() => {
                    window.location.href = 'login.html';
                }, 1500);
            } else {
                document.getElementById('loginError').textContent = result.message;
            }
        });
    }
    
    // Загрузка каталога товаров
    const itemsList = document.getElementById('itemsList');
    if (itemsList && window.location.pathname.includes('catalog.html')) {
        if (!currentUser) {
            window.location.href = 'login.html';
            return;
        }
        
        // Показываем ссылку на админ-панель для администратора
        if (currentUser.role === 'admin') {
            const adminLink = document.getElementById('adminLink');
            if (adminLink) adminLink.style.display = 'inline';
        }
        
        loadItemsCatalog();
        loadUserRentals();
    }
    
    // Загрузка админ-панели
    if (window.location.pathname.includes('admin.html')) {
        if (!currentUser || currentUser.role !== 'admin') {
            window.location.href = 'catalog.html';
            return;
        }
        
        loadAdminItems();
        setupAdminModal();
    }
    
    // Обработка выхода
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logoutUser();
        });
    }
});

// Загрузка товаров в каталоге
function loadItemsCatalog() {
    const itemsList = document.getElementById('itemsList');
    if (!itemsList) return;
    
    const items = getItems();
    itemsList.innerHTML = '';
    
    items.forEach(item => {
        const itemCard = document.createElement('div');
        itemCard.className = 'item-card';
        
        itemCard.innerHTML = `
            <h3>${item.name}</h3>
            <p>${item.description}</p>
            <div class="item-actions">
                <span class="availability ${item.available ? 'available' : 'unavailable'}">
                    ${item.available ? 'Доступен' : 'Недоступен'}
                </span>
                ${item.available ? 
                    `<button class="btn btn-primary rent-btn" data-id="${item.id}">Забрать</button>` : 
                    ''
                }
            </div>
        `;
        
        itemsList.appendChild(itemCard);
    });
    
    // Обработка кнопок "Забрать"
    document.querySelectorAll('.rent-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemId = parseInt(this.getAttribute('data-id'));
            
            if (rentItem(itemId)) {
                showNotification('Предметы ждут Вас в отделении социальной защиты');
                loadItemsCatalog();
                loadUserRentals();
            } else {
                showNotification('Ошибка при оформлении проката', false);
            }
        });
    });
}

// Загрузка информации о прокате пользователя
function loadUserRentals() {
    const rentalInfo = document.getElementById('rentalInfo');
    const userRentals = document.getElementById('userRentals');
    
    if (!rentalInfo || !userRentals) return;
    
    const rentals = getUserRentals(currentUser.id);
    
    if (rentals.length > 0) {
        rentalInfo.style.display = 'block';
        userRentals.innerHTML = '';
        
        rentals.forEach(rental => {
            const rentalItem = document.createElement('div');
            rentalItem.className = 'rental-item';
            rentalItem.innerHTML = `
                <h4>${rental.itemName}</h4>
                <p>Дата взятия: ${formatDate(rental.rentalDate)}</p>
                <p>Дата возврата: ${formatDate(rental.returnDate)}</p>
            `;
            
            userRentals.appendChild(rentalItem);
        });
    } else {
        rentalInfo.style.display = 'none';
    }
}

// Загрузка товаров в админ-панели
function loadAdminItems() {
    const itemsList = document.getElementById('itemsList');
    if (!itemsList) return;
    
    const items = getItems();
    itemsList.innerHTML = '';
    
    items.forEach(item => {
        const itemCard = document.createElement('div');
        itemCard.className = 'item-card';
        
        itemCard.innerHTML = `
            <h3>${item.name}</h3>
            <p>${item.description}</p>
            <div class="item-actions">
                <span class="availability ${item.available ? 'available' : 'unavailable'}">
                    ${item.available ? 'Доступен' : 'Недоступен'}
                </span>
                <div>
                    <button class="btn btn-edit edit-btn" data-id="${item.id}">Редактировать</button>
                    <button class="btn btn-danger delete-btn" data-id="${item.id}">Удалить</button>
                </div>
            </div>
        `;
        
        itemsList.appendChild(itemCard);
    });
    
    // Обработка кнопок редактирования
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemId = parseInt(this.getAttribute('data-id'));
            openItemModal(itemId);
        });
    });
    
    // Обработка кнопок удаления
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemId = parseInt(this.getAttribute('data-id'));
            
            if (confirm('Вы уверены, что хотите удалить этот предмет?')) {
                if (deleteItem(itemId)) {
                    showNotification('Предмет удален');
                    loadAdminItems();
                } else {
                    showNotification('Ошибка при удалении предмета', false);
                }
            }
        });
    });
}

// Настройка модального окна для админ-панели
function setupAdminModal() {
    const modal = document.getElementById('itemModal');
    const addItemBtn = document.getElementById('addItemBtn');
    const closeBtn = document.querySelector('.close');
    const itemForm = document.getElementById('itemForm');
    
    if (addItemBtn) {
        addItemBtn.addEventListener('click', function() {
            openItemModal();
        });
    }
    
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }
    
    if (itemForm) {
        itemForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const itemId = document.getElementById('itemId').value;
            const name = document.getElementById('itemName').value;
            const description = document.getElementById('itemDescription').value;
            
            if (itemId) {
                // Редактирование существующего предмета
                if (updateItem(parseInt(itemId), name, description)) {
                    showNotification('Предмет обновлен');
                    modal.style.display = 'none';
                    loadAdminItems();
                } else {
                    showNotification('Ошибка при обновлении предмета', false);
                }
            } else {
                // Добавление нового предмета
                addItem(name, description);
                showNotification('Предмет добавлен');
                modal.style.display = 'none';
                loadAdminItems();
            }
        });
    }
    
    // Закрытие модального окна при клике вне его
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
}

// Открытие модального окна для добавления/редактирования товара
function openItemModal(itemId = null) {
    const modal = document.getElementById('itemModal');
    const modalTitle = document.getElementById('modalTitle');
    const itemIdInput = document.getElementById('itemId');
    const itemNameInput = document.getElementById('itemName');
    const itemDescriptionInput = document.getElementById('itemDescription');
    
    if (itemId) {
        // Редактирование существующего предмета
        modalTitle.textContent = 'Редактировать предмет';
        const items = getItems();
        const item = items.find(i => i.id === itemId);
        
        if (item) {
            itemIdInput.value = item.id;
            itemNameInput.value = item.name;
            itemDescriptionInput.value = item.description;
        }
    } else {
        // Добавление нового предмета
        modalTitle.textContent = 'Добавить предмет';
        itemIdInput.value = '';
        itemNameInput.value = '';
        itemDescriptionInput.value = '';
    }
    
    modal.style.display = 'flex';
}
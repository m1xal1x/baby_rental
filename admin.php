<?php 
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header('Location: catalog.php');
    exit();
}

// Получение товаров
$stmt = $pdo->query("SELECT * FROM items");
$items = $stmt->fetchAll();

// Обработка добавления/редактирования товара
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_item'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        
        $stmt = $pdo->prepare("INSERT INTO items (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        
        $_SESSION['success'] = 'Предмет добавлен';
        header('Location: admin.php');
        exit();
    }
    
    if (isset($_POST['edit_item'])) {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        
        $stmt = $pdo->prepare("UPDATE items SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $description, $id]);
        
        $_SESSION['success'] = 'Предмет обновлен';
        header('Location: admin.php');
        exit();
    }
    
    if (isset($_POST['delete_item'])) {
        $id = $_POST['id'];
        
        $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['success'] = 'Предмет удален';
        header('Location: admin.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Пункт проката</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Пункт проката предметов первой необходимости для новорожденных</h1>
            <nav>
                <a href="catalog.php">Каталог</a>
                <a href="logout.php">Выйти</a>
            </nav>
        </header>
        
        <main class="main-content">
            <h2>Панель администратора</h2>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="notification success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <div class="admin-actions">
                <button onclick="openModal()" class="btn btn-primary">Добавить предмет</button>
            </div>
            
            <div class="items-grid">
                <?php foreach ($items as $item): ?>
                    <div class="item-card">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                        <div class="item-actions">
                            <span class="availability <?php echo $item['available'] ? 'available' : 'unavailable'; ?>">
                                <?php echo $item['available'] ? 'Доступен' : 'Недоступен'; ?>
                            </span>
                            <div>
                                <button onclick="editItem(<?php echo $item['id']; ?>, '<?php echo addslashes($item['name']); ?>', '<?php echo addslashes($item['description']); ?>')" class="btn btn-edit">Редактировать</button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="delete_item" class="btn btn-danger" onclick="return confirm('Вы уверены?')">Удалить</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
        
        <footer>
            <p>soczachkras@mail.ru</p>
        </footer>
    </div>
    
    <!-- Модальное окно -->
    <div id="itemModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3 id="modalTitle">Добавить предмет</h3>
            <form method="POST" id="itemForm">
                <input type="hidden" id="itemId" name="id">
                <div class="form-group">
                    <label for="itemName">Название:</label>
                    <input type="text" id="itemName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="itemDescription">Описание:</label>
                    <textarea id="itemDescription" name="description" required></textarea>
                </div>
                <button type="submit" id="submitBtn" name="add_item" class="btn btn-primary">Сохранить</button>
            </form>
        </div>
    </div>
    
    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'Добавить предмет';
            document.getElementById('itemId').value = '';
            document.getElementById('itemName').value = '';
            document.getElementById('itemDescription').value = '';
            document.getElementById('submitBtn').name = 'add_item';
            document.getElementById('itemModal').style.display = 'flex';
        }
        
        function editItem(id, name, description) {
            document.getElementById('modalTitle').textContent = 'Редактировать предмет';
            document.getElementById('itemId').value = id;
            document.getElementById('itemName').value = name;
            document.getElementById('itemDescription').value = description;
            document.getElementById('submitBtn').name = 'edit_item';
            document.getElementById('itemModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('itemModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('itemModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
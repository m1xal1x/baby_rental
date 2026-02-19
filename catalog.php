<?php 
include 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];

// Получение товаров
$stmt = $pdo->query("SELECT * FROM items");
$items = $stmt->fetchAll();

// Получение арендованных товаров пользователя
$stmt = $pdo->prepare("SELECT r.*, i.name as item_name FROM rentals r JOIN items i ON r.item_id = i.id WHERE r.user_id = ? AND r.status = 'active'");
$stmt->execute([$user['id']]);
$userRentals = $stmt->fetchAll();

// Обработка взятия товара
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rent_item'])) {
    $itemId = $_POST['item_id'];
    
    // Проверяем доступность товара
    $stmt = $pdo->prepare("SELECT available FROM items WHERE id = ?");
    $stmt->execute([$itemId]);
    $item = $stmt->fetch();
    
    if ($item && $item['available']) {
        // Обновляем доступность товара
        $stmt = $pdo->prepare("UPDATE items SET available = FALSE WHERE id = ?");
        $stmt->execute([$itemId]);
        
        // Создаем запись о прокате
        $rentalDate = date('Y-m-d');
        $returnDate = date('Y-m-d', strtotime('+1 year'));
        
        $stmt = $pdo->prepare("INSERT INTO rentals (user_id, item_id, rental_date, return_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user['id'], $itemId, $rentalDate, $returnDate]);
        
        $_SESSION['success'] = 'Предметы ждут Вас в отделении социальной защиты';
        header('Location: catalog.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог - Пункт проката</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Пункт проката предметов первой необходимости для новорожденных</h1>
            <nav>
                <span>Добро пожаловать, <?php echo htmlspecialchars($user['first_name']); ?>!</span>
                <?php if ($user['role'] == 'admin'): ?>
                    <a href="admin.php">Панель администратора</a>
                <?php endif; ?>
                <a href="logout.php">Выйти</a>
            </nav>
        </header>
        
        <main class="main-content">
            <h2>Доступные предметы для проката</h2>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="notification success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <div class="items-grid">
                <?php foreach ($items as $item): ?>
                    <div class="item-card">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                        <div class="item-actions">
                            <span class="availability <?php echo $item['available'] ? 'available' : 'unavailable'; ?>">
                                <?php echo $item['available'] ? 'Доступен' : 'Недоступен'; ?>
                            </span>
                            <?php if ($item['available']): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="rent_item" class="btn btn-primary">Забрать</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (!empty($userRentals)): ?>
                <div class="rental-info">
                    <h3>Ваши взятые предметы</h3>
                    <?php foreach ($userRentals as $rental): ?>
                        <div class="rental-item">
                            <h4><?php echo htmlspecialchars($rental['item_name']); ?></h4>
                            <p>Дата взятия: <?php echo date('d.m.Y', strtotime($rental['rental_date'])); ?></p>
                            <p>Дата возврата: <?php echo date('d.m.Y', strtotime($rental['return_date'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>soczachkras@mail.ru</p>
        </footer>
    </div>
</body>
</html>
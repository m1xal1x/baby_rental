<?php include 'config.php'; ?>

<?php
// Получаем последние опубликованные отзывы
$stmt = $pdo->query("
    SELECT r.*, u.first_name, u.last_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.status = 'published' 
    ORDER BY r.created_date DESC 
    LIMIT 6
");
$reviews = $stmt->fetchAll();

// Обработка отправки формы обратной связи
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_feedback'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = $_POST['subject'];
    $message = trim($_POST['message']);
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Введите имя';
    if (empty($email)) $errors[] = 'Введите email';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email';
    if (empty($subject)) $errors[] = 'Выберите тему';
    if (empty($message)) $errors[] = 'Введите сообщение';
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        $_SESSION['feedback_success'] = 'Спасибо за обращение! Мы ответим вам в ближайшее время.';
    } else {
        $_SESSION['feedback_error'] = implode('<br>', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пункт проката для новорожденных</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Пункт проката предметов первой необходимости для новорожденных</h1>
        </header>
        
        <main class="main-content">
            <div class="welcome-section">
                <h2>Добро пожаловать!</h2>
                <p>Мы предоставляем в прокат предметы первой необходимости для новорожденных детей. Зарегистрируйтесь или войдите в систему, чтобы воспользоваться нашими услугами.</p>
                
                <div class="button-group">
                    <a href="login.php" class="btn btn-primary">Войти</a>
                    <a href="register.php" class="btn btn-secondary">Зарегистрироваться</a>
                </div>
            </div>

            <!-- Блок с отзывами -->
            <?php if (!empty($reviews)): ?>
            <section class="reviews-section">
                <h2>Отзывы наших клиентов</h2>
                <div class="reviews-grid">
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <strong><?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></strong>
                            <span class="review-date"><?php echo date('d.m.Y', strtotime($review['created_date'])); ?></span>
                        </div>
                        <div class="review-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?php echo $i <= $review['rating'] ? 'filled' : ''; ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <p class="review-comment"><?php echo htmlspecialchars($review['comment']); ?></p>
                        <?php if ($review['item_id']): ?>
                            <small class="review-item">О товаре: <?php 
                                $item_stmt = $pdo->prepare("SELECT name FROM items WHERE id = ?");
                                $item_stmt->execute([$review['item_id']]);
                                $item = $item_stmt->fetch();
                                echo htmlspecialchars($item['name']);
                            ?></small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Форма обратной связи -->
            <section class="feedback-section">
                <h2>Остались вопросы? Свяжитесь с нами</h2>
                
                <?php if (isset($_SESSION['feedback_success'])): ?>
                    <div class="success-message">
                        <?php echo $_SESSION['feedback_success']; unset($_SESSION['feedback_success']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['feedback_error'])): ?>
                    <div class="error-message">
                        <?php echo $_SESSION['feedback_error']; unset($_SESSION['feedback_error']); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="feedback-form">
                    <div class="form-group">
                        <label for="name">Ваше имя:</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['first_name'] . ' ' . $_SESSION['user']['last_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required
                               value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Тема:</label>
                        <select id="subject" name="subject" required>
                            <option value="">Выберите тему</option>
                            <option value="question">Вопрос о прокате</option>
                            <option value="suggestion">Предложение</option>
                            <option value="problem">Проблема с работой сайта</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Сообщение:</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" name="send_feedback" class="btn btn-primary">Отправить сообщение</button>
                </form>
            </section>
        </main>
        
        <footer>
            <p>soczachkras@mail.ru</p>
        </footer>
    </div>
</body>
</html>
<?php 
include 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $patronymic = trim($_POST['patronymic']);
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    
    // Валидация
    if (empty($firstName)) $errors['firstName'] = 'Введите имя';
    if (empty($lastName)) $errors['lastName'] = 'Введите фамилию';
    if (empty($login)) $errors['login'] = 'Введите логин';
    if (empty($password)) $errors['password'] = 'Введите пароль';
    if (strlen($password) < 6) $errors['password'] = 'Пароль должен содержать не менее 6 символов';
    if (empty($email)) $errors['email'] = 'Введите email';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Введите корректный email';
    
    // Проверка уникальности логина
    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $stmt->execute([$login]);
    if ($stmt->fetch()) {
        $errors['login'] = 'Пользователь с таким логином уже существует';
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, patronymic, login, password, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$firstName, $lastName, $patronymic, $login, $password, $email]);
        
        $_SESSION['success'] = 'Регистрация прошла успешно';
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Пункт проката</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Пункт проката предметов первой необходимости для новорожденных</h1>
        </header>
        
        <main class="main-content">
            <div class="auth-form">
                <h2>Регистрация</h2>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="firstName">Имя:</label>
                        <input type="text" id="firstName" name="firstName" value="<?php echo isset($_POST['firstName']) ? htmlspecialchars($_POST['firstName']) : ''; ?>" required>
                        <?php if (isset($errors['firstName'])): ?>
                            <span class="error-message"><?php echo $errors['firstName']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="lastName">Фамилия:</label>
                        <input type="text" id="lastName" name="lastName" value="<?php echo isset($_POST['lastName']) ? htmlspecialchars($_POST['lastName']) : ''; ?>" required>
                        <?php if (isset($errors['lastName'])): ?>
                            <span class="error-message"><?php echo $errors['lastName']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="patronymic">Отчество:</label>
                        <input type="text" id="patronymic" name="patronymic" value="<?php echo isset($_POST['patronymic']) ? htmlspecialchars($_POST['patronymic']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="login">Логин:</label>
                        <input type="text" id="login" name="login" value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" required>
                        <?php if (isset($errors['login'])): ?>
                            <span class="error-message"><?php echo $errors['login']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Пароль:</label>
                        <input type="password" id="password" name="password" required>
                        <?php if (isset($errors['password'])): ?>
                            <span class="error-message"><?php echo $errors['password']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Почта:</label>
                        <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <span class="error-message"><?php echo $errors['email']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                </form>
                
                <p>Уже есть аккаунт? <a href="login.php">Войдите</a></p>
                <p><a href="index.php">Вернуться на главную</a></p>
            </div>
        </main>
        
        <footer>
            <p>soczachkras@mail.ru</p>
        </footer>
    </div>
</body>
</html>
<?php
require_once 'classes/db.php';
require_once 'classes/User.php';

$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'academy_db';

$db_app = new Database();
$connection = $db_app->connect($host, $db_user, $db_pass, $db_name);

$currentUser = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reg'])) {
    $login = $_POST['u_login'] ?? '';
    $password = $_POST['u_pass'] ?? '';
    $email = $_POST['u_email'] ?? '';

    if (!empty($login) && !empty($password) && !empty($email)) {
        $currentUser = new User($login, $password, $email);
        
        $currentUser->toDb($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Домашнее задание №4</title>
</head>
<body>
    <h2>Регистрация пользователя</h2>
    
    <form action="index.php" method="POST">
        <label>Логин:</label><br>
        <input type="text" name="u_login" required><br><br>
        
        <label>Пароль:</label><br>
        <input type="password" name="u_pass" required><br><br>
        
        <label>E-mail:</label><br>
        <input type="email" name="u_email" required><br><br>
        
        <button type="submit" name="submit_reg">Зарегистрироваться</button>
    </form>

    <?php
    if ($currentUser) {
        $currentUser->show();
    }
    ?>
</body>
</html>
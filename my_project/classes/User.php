<?php
class User {
    public $login;
    public $pass;
    public $email;

    
    public function __construct($login, $pass, $email) {
        $this->login = $login;
        $this->pass = $pass;
        $this->email = $email;
    }

    
    public function show() {
        echo "<div style='border: 2px solid #444; padding: 15px; margin: 20px 0; background-color: #f9f9f9;'>";
        echo "<h4>Профиль пользователя:</h4>";
        echo "<b>Логин:</b> " . htmlspecialchars($this->login) . "<br>";
        echo "<b>Email:</b> " . htmlspecialchars($this->email) . "<br>";
        echo "</div>";
    }

    
    public function toDb($db_connection) {
        $sql = "INSERT INTO Users (login, pass, email) VALUES (?, ?, ?)";
        $stmt = $db_connection->prepare($sql);
        
        $stmt->bind_param("sss", $this->login, $this->pass, $this->email);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>Успех: Данные сохранены в базу данных.</p>";
        } else {
            echo "<p style='color: red;'>Ошибка сохранения: " . $db_connection->error . "</p>";
        }
        $stmt->close();
    }
}
?>
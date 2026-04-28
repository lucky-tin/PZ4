<?php
/** @var mysqli $conn */
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $pass  = isset($_POST['password']) ? $_POST['password'] : '';
    if (!empty($email) && !empty($pass)) {
        // Хешируем пароль для безопасности
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (email, password) VALUES ('$email', '$hash')";
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php");
            exit;
        } else {
            echo "Ошибка: Электронный адрес уже занят.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<?php require_once 'sectionHead.php' ?>
<body>
<div class="container">
    <?php require_once 'sectionNavbar.php' ?>
    <form action="register.php" method="POST" class="mt-5">
        <h3>Реєстрація (MySQL)</h3>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Пароль</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Зареєструватися</button>
    </form>
</div>
</body>
</html>
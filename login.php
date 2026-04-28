<?php
/** @var mysqli $conn */
require_once 'db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $pass  = isset($_POST['password']) ? $_POST['password'] : '';
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user'] = $user['email'];
            header("Location: guestbook.php");
            exit;
        }
    }
    echo "Невірний логін або пароль";
}
?>
<!DOCTYPE html>
<html lang="uk">
<?php require_once 'sectionHead.php' ?>
<body>
<div class="container">
    <?php require_once 'sectionNavbar.php' ?>
    <form action="login.php" method="POST" class="mt-5">
        <h3>Вхід (MySQL)</h3>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Пароль</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Увійти</button>
    </form>
</div>
</body>
</html>
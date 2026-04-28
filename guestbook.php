<?php
/** @var mysqli $conn */
require_once 'db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $name  = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
    $text  = isset($_POST['text']) ? mysqli_real_escape_string($conn, $_POST['text']) : '';
    if (!empty($email) && !empty($name) && !empty($text)) {
        $date = date('Y-m-d H:i:s');
        $sql = "INSERT INTO comments (name, email, text, date) VALUES ('$name', '$email', '$text', '$date')";
        if (mysqli_query($conn, $sql)) {
            header("Location: guestbook.php");
            exit;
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
    <br>
    <div class="card card-primary">
        <div class="card-header bg-primary text-light">Залишити відгук у MySQL</div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-6">
                    <form action="guestbook.php" method="POST">
                        <div class="mb-3">
                            <label for="inputEmail" class="form-label">Email</label>
                            <input type="email" name="email" id="inputEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="inputName" class="form-label">Ім'я</label>
                            <input type="text" name="name" id="inputName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="inputText" class="form-label">Повідомлення</label>
                            <textarea name="text" id="inputText" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Відправити в базу</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="card card-primary">
        <div class="card-header bg-body-secondary text-dark">Відгуки з бази даних</div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12">
                    <?php
                    $sql = "SELECT * FROM comments ORDER BY date DESC";
                    $result = mysqli_query($conn, $sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<div class='border-bottom mb-3 pb-2'>";
                            echo "<strong>" . htmlspecialchars($row['name']) . "</strong> ";
                            echo "<small class='text-muted'>" . $row['date'] . "</small><br>";
                            echo "<span>" . htmlspecialchars($row['text']) . "</span>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p class='text-muted'>У базі даних ще немає відгуків.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
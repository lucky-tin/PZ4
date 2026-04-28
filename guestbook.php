<?php
session_start();
$filename = 'comments.csv';

// Обробка методу POST: отримання та збереження відгуку
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $name  = isset($_POST['name']) ? $_POST['name'] : '';
    $text  = isset($_POST['text']) ? $_POST['text'] : '';

    if (!empty($email) && !empty($name) && !empty($text)) {
        $comment = [
                'email' => $email,
                'name'  => $name,
                'text'  => $text,
                'date'  => date('d.m.Y H:i')
        ];

        // Збереження даних у форматі JSON у файл
        $jsonString = json_encode($comment);
        $fileStream = fopen($filename, 'a');
        if ($fileStream) {
            fwrite($fileStream, $jsonString . "\n");
            fclose($fileStream);
        }

        header("Location: guestbook.php");
        exit;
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
        <div class="card-header bg-primary text-light">
            Залишити відгук
        </div>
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
                        <button type="submit" class="btn btn-primary">Відправити</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <br>

    <div class="card card-primary">
        <div class="card-header bg-body-secondary text-dark">
            Відгуки відвідувачів
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12">
                    <?php
                    // Рендеринг коментарів з файлу CSV
                    if (file_exists($filename)) {
                        $fileStream = fopen($filename, "r");
                        while (($jsonString = fgets($fileStream)) !== false) {
                            $array = json_decode($jsonString, true);
                            if (empty($array)) continue;

                            echo "<div class='border-bottom mb-3 pb-2'>";
                            echo "<strong>" . htmlspecialchars($array['name']) . "</strong> ";
                            echo "<small class='text-muted'>" . $array['date'] . "</small><br>";
                            echo "<span>" . htmlspecialchars($array['text']) . "</span>";
                            echo "</div>";
                        }
                        fclose($fileStream);
                    } else {
                        echo "<p class='text-muted'>Поки що немає жодного відгуку.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
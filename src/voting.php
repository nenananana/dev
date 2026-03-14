<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
if (!$id) {
    die("ID опроса не указан.");
}

$stmt = $pdo->prepare("SELECT * FROM polls WHERE id = ?");
$stmt->execute([$id]);
$pollData = $stmt->fetch();

if (!$pollData) {
    die("Опрос не найден в базе.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answers'])) {
    foreach ($_POST['answers'] as $question_id => $option_id) {
        $stmt = $pdo->prepare("UPDATE options SET votes = votes + 1 WHERE id = ?");
        $stmt->execute([(int)$option_id]);
    }
    header("Location: stat.php?id=$id");
    exit;
}

// Получаем вопросы
$qStmt = $pdo->prepare("SELECT * FROM questions WHERE poll_id = ?");
$qStmt->execute([$id]);
$questions = $qStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pollData['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff0f5;
        }

        .main-card {
            border: none;
            border-radius: 15px;
            border-left: 6px solid #ff69b4;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            background: white;
        }

        .question-block {
            border: none;
            border-left: 4px solid #ff69b4;
            background: #fffafd;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .text-pink {
            color: #d63384;
        }

        .question-title {
            color: #c21875;
            font-weight: 700;
        }

        .btn-pink {
            background-color: #ff69b4;
            color: white;
            border: none;
        }

        .btn-pink:hover {
            background-color: #ff1493;
            color: white;
        }

        .back-link {
            color: #a64d79;
            text-decoration: none;
        }

        .back-link:hover {
            color: #ff1493;
        }

        .form-check-input:checked {
            background-color: #ff69b4;
            border-color: #ff69b4;
        }

        .form-check-input:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.2);
        }

        .form-check-label {
            color: #6f3553;
        }
    </style>
</head>
<body>
    <div class="container py-5" style="max-width: 700px;">
        <div class="main-card p-4">
            <h1 class="text-pink h3 mb-4"><?= htmlspecialchars($pollData['title']) ?></h1>
            
            <form method="POST">
                <?php foreach ($questions as $q): ?>
                    <div class="question-block">
                        <h5 class="question-title mb-3"><?= htmlspecialchars($q['question_text']) ?></h5>
                        <?php
                        $oStmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
                        $oStmt->execute([$q['id']]);
                        while ($o = $oStmt->fetch()):
                        ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="answers[<?= $q['id'] ?>]" 
                                       value="<?= $o['id'] ?>" id="opt<?= $o['id'] ?>" required>
                                <label class="form-check-label" for="opt<?= $o['id'] ?>">
                                    <?= htmlspecialchars($o['option_text']) ?>
                                </label>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endforeach; ?>
                
                <button type="submit" class="btn btn-pink w-100 py-3 fw-bold">Отправить мои ответы</button>
                <div class="text-center mt-3">
                    <a href="catalog.php" class="back-link">← Назад к списку</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


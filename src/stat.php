<?php
require 'db.php';
$id = $_GET['id'] ?? null;

$poll = $pdo->prepare("SELECT * FROM polls WHERE id = ?");
$poll->execute([$id]);
$pollData = $poll->fetch();

$questions = $pdo->prepare("SELECT * FROM questions WHERE poll_id = ?");
$questions->execute([$id]);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результаты: <?= htmlspecialchars($pollData['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff0f5;
        }

        .card {
            border: none;
            border-radius: 15px;
            border-left: 6px solid #ff69b4;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            background: white;
        }

        .text-pink {
            color: #d63384;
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

        .btn-outline-pink {
            border: 1px solid #ff69b4;
            color: #ff69b4;
            background: white;
        }

        .btn-outline-pink:hover {
            background-color: #ff69b4;
            color: white;
        }

        .result-block {
            padding: 20px 0;
            border-bottom: 1px solid #f3c6db;
        }

        .result-block:last-child {
            border-bottom: none;
        }

        .progress {
            height: 12px;
            border-radius: 999px;
            background-color: #f8d7e6;
            overflow: hidden;
        }

        .progress-bar-pink {
            background: linear-gradient(90deg, #ff69b4, #ff1493);
        }

        .question-title {
            color: #c21875;
            font-weight: 700;
        }

        .muted-pink {
            color: #a64d79;
        }
    </style>
</head>
<body>
    <div class="container py-5" style="max-width: 800px;">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <h1 class="text-pink h3 m-0">
                        Результаты: <?= htmlspecialchars($pollData['title']) ?>
                    </h1>
                    <a href="home.php" class="btn btn-outline-pink btn-sm">На главную</a>
                </div>

                <?php while ($q = $questions->fetch()): ?>
                    <div class="result-block">
                        <h5 class="question-title mb-3">
                            <?= htmlspecialchars($q['question_text']) ?>
                        </h5>

                        <?php
                        $options = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
                        $options->execute([$q['id']]);
                        $opts = $options->fetchAll();
                        $totalVotes = array_sum(array_column($opts, 'votes'));

                        foreach ($opts as $o):
                            $percent = $totalVotes > 0 ? round(($o['votes'] / $totalVotes) * 100) : 0;
                        ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1 small">
                                    <span class="muted-pink"><?= htmlspecialchars($o['option_text']) ?></span>
                                    <span class="fw-bold text-pink"><?= $o['votes'] ?> чел. (<?= $percent ?>%)</span>
                                </div>

                                <div class="progress">
                                    <div 
                                        class="progress-bar progress-bar-pink" 
                                        role="progressbar" 
                                        style="width: <?= $percent ?>%;"
                                        aria-valuenow="<?= $percent ?>" 
                                        aria-valuemin="0" 
                                        aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php if ($totalVotes == 0): ?>
                            <div class="small muted-pink mt-2">Пока что никто не проголосовал</div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>


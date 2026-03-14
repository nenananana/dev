<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    // Вставляем опрос и получаем его ID
    $stmt = $pdo->prepare("INSERT INTO polls (title) VALUES (?) RETURNING id");
    $stmt->execute([$title]);
    $pollId = $stmt->fetchColumn();

    if (isset($_POST['questions'])) {
        foreach ($_POST['questions'] as $index => $qText) {
            // Вставляем вопрос
            $stmt = $pdo->prepare("INSERT INTO questions (poll_id, question_text) VALUES (?, ?) RETURNING id");
            $stmt->execute([$pollId, $qText]);
            $qId = $stmt->fetchColumn();

            // Вставляем варианты ответов для этого вопроса
            if (isset($_POST['options'][$index])) {
                foreach ($_POST['options'][$index] as $oText) {
                    $stmt = $pdo->prepare("INSERT INTO options (question_id, option_text) VALUES (?, ?)");
                    $stmt->execute([$qId, $oText]);
                }
            }
        }
    }
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать опрос</title>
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

        .question-block { 
            border: none;
            border-left: 4px solid #ff69b4; 
            background: #fffafd; 
            padding: 20px; 
            margin-bottom: 20px; 
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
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

        .form-control {
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.2);
        }

        .text-pink {
            color: #d63384;
        }

        .option-btn {
            color: #d63384;
            font-weight: 500;
        }

        .option-btn:hover {
            color: #ff1493;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card p-4">
                <h1 class="text-center text-pink mb-4">Новый опрос</h1>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-pink">Название темы</label>
                        <input type="text" name="title" class="form-control form-control-lg" placeholder="Например: Отзыв о курсе" required>
                    </div>

                    <div id="questions-container"></div>

                    <div class="d-flex gap-2 mb-4">
                        <button type="button" class="btn btn-outline-pink" onclick="addQuestion()">+ Добавить вопрос</button>
                    </div>
                    
                    <button type="submit" class="btn btn-pink btn-lg w-100">Сохранить опрос</button>

                    <div class="text-center mt-4">
                        <a href="home.php" class="text-decoration-none" style="color: #ff69b4;">← На главную</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let questionCounter = 0;

function addQuestion() {
    const container = document.getElementById('questions-container');
    const qIndex = questionCounter++;
    
    const div = document.createElement('div');
    div.className = 'question-block';
    div.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 text-pink">Вопрос</h5>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.parentElement.remove()">Удалить вопрос</button>
        </div>
        <input type="text" name="questions[${qIndex}]" class="form-control mb-3 fw-bold" placeholder="Введите текст вопроса" required>
        
        <div class="options-list ms-2 mb-2"></div>

        <button type="button" class="btn btn-sm option-btn text-decoration-none" onclick="addOption(this, ${qIndex})">+ Добавить вариант ответа</button>
    `;
    container.appendChild(div);
}

function addOption(btn, qIndex) {
    const optionsList = btn.previousElementSibling;
    const optDiv = document.createElement('div');
    optDiv.className = 'input-group mb-2';
    optDiv.innerHTML = `
        <input type="text" name="options[${qIndex}][]" class="form-control" placeholder="Вариант ответа" required>
        <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">×</button>
    `;
    optionsList.appendChild(optDiv);
}

addQuestion();
</script>
</body>
</html>


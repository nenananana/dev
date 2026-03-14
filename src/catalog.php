<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_poll_id'])) {
    $deleteId = (int)$_POST['delete_poll_id'];

    try {
        $pdo->beginTransaction();

        // Удаляем варианты ответов, связанные с вопросами этого опроса
        $stmt = $pdo->prepare("
            DELETE FROM options
            WHERE question_id IN (
                SELECT id FROM questions WHERE poll_id = ?
            )
        ");
        $stmt->execute([$deleteId]);

        // Удаляем вопросы
        $stmt = $pdo->prepare("DELETE FROM questions WHERE poll_id = ?");
        $stmt->execute([$deleteId]);

        // Удаляем сам опрос
        $stmt = $pdo->prepare("DELETE FROM polls WHERE id = ?");
        $stmt->execute([$deleteId]);

        $pdo->commit();

        header("Location: catalog.php");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Ошибка при удалении опроса: " . $e->getMessage());
    }
}

$polls = $pdo->query("SELECT * FROM polls ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог опросов</title>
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

        .title-pink {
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

        .btn-delete {
            background-color: #fff;
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .btn-delete:hover {
            background-color: #dc3545;
            color: white;
        }

        .back-link {
            color: #ff69b4;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            color: #ff1493;
        }

        /* Модальное окно */
        .modal-content {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        .modal-header {
            background-color: #fff0f5;
            border-bottom: 1px solid #f3c6db;
        }

        .modal-title {
            color: #d63384;
            font-weight: 700;
        }

        .modal-body {
            background: #fffafd;
            color: #6f3553;
        }

        .modal-footer {
            background: #fff;
            border-top: 1px solid #f3c6db;
        }

        .text-pink {
            color: #d63384;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="text-center mb-4 title-pink">Доступные формы</h2>

    <?php if (empty($polls)): ?>
        <div class="card p-4 text-center">
            <p class="m-0 text-muted">Пока что опросов нет</p>
        </div>
    <?php else: ?>
        <?php foreach ($polls as $poll): ?>
            <div class="card p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h5 class="m-0"><?= htmlspecialchars($poll['title']) ?></h5>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="voting.php?id=<?= $poll['id'] ?>" class="btn btn-pink btn-sm">Пройти</a>
                        <a href="stat.php?id=<?= $poll['id'] ?>" class="btn btn-outline-pink btn-sm">Итоги</a>

                        <form method="POST" class="m-0 delete-form">
                            <input type="hidden" name="delete_poll_id" value="<?= $poll['id'] ?>">
                            <button
                                type="button"
                                class="btn btn-delete btn-sm open-delete-modal"
                                data-poll-title="<?= htmlspecialchars($poll['title']) ?>">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="home.php" class="back-link">← На главную</a>
    </div>
</div>

<!-- Модальное окно удаления -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Ты действительно хочешь удалить этот опрос?</p>
                <p class="mb-0 fw-bold text-pink" id="deletePollTitle"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-pink" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-delete" id="confirmDeleteBtn">Удалить</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let currentDeleteForm = null;

    const deleteModalElement = document.getElementById('deleteModal');
    const deleteModal = new bootstrap.Modal(deleteModalElement);
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const deletePollTitle = document.getElementById('deletePollTitle');

    document.querySelectorAll('.open-delete-modal').forEach(button => {
        button.addEventListener('click', function () {
            currentDeleteForm = this.closest('form');
            deletePollTitle.textContent = this.dataset.pollTitle;
            deleteModal.show();
        });
    });

    confirmDeleteBtn.addEventListener('click', function () {
        if (currentDeleteForm) {
            currentDeleteForm.submit();
        }
    });
</script>
</body>
</html>



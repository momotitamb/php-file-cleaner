<?php

$dir = $_POST['dir'] ?? '';
$find = $_POST['find'] ?? '';
$replace = $_POST['replace'] ?? '';
$action = $_POST['action'] ?? '';
$applyTo = $_POST['apply_to'] ?? [];
$recursive = isset($_POST['recursive']);
$deletePattern  = $_POST['delete_pattern'] ?? '';
$deletePreview  = [];

$preview = [];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $dir && $find !== '' && !empty($applyTo)) {

    if ($recursive) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        foreach ($iterator as $fileInfo) {
            $item    = $fileInfo->getFilename();
            $isDir   = $fileInfo->isDir();
            $isFile  = $fileInfo->isFile();
            $itemDir = $fileInfo->getPath();

            if ($isDir && in_array('folders', $applyTo)) {
                $newName = str_replace($find, $replace, $item);
                if ($newName !== $item) $preview[] = ['old' => $item, 'new' => $newName, 'dir' => $itemDir];
            }
            if ($isFile && in_array('files', $applyTo)) {
                $newName = str_replace($find, $replace, $item);
                if ($newName !== $item) $preview[] = ['old' => $item, 'new' => $newName, 'dir' => $itemDir];
            }
        }
    } else {
        $items = scandir($dir);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') continue;
            $fullPath = $dir . DIRECTORY_SEPARATOR . $item;

            if (is_dir($fullPath) && in_array('folders', $applyTo)) {
                $newName = str_replace($find, $replace, $item);
                if ($newName !== $item) $preview[] = ['old' => $item, 'new' => $newName, 'dir' => $dir];
            }
            if (is_file($fullPath) && in_array('files', $applyTo)) {
                $newName = str_replace($find, $replace, $item);
                if ($newName !== $item) $preview[] = ['old' => $item, 'new' => $newName, 'dir' => $dir];
            }
        }
    }

    if ($action === 'apply' && !empty($preview)) {
        foreach ($preview as $p) {
            rename(
                $p['dir'] . DIRECTORY_SEPARATOR . $p['old'],
                $p['dir'] . DIRECTORY_SEPARATOR . $p['new']
            );
        }
        $message     = 'Готово! Переименовано: ' . count($preview) . ' элементов.';
        $messageType = 'success';
        $preview     = [];
    }
}

// --- Логика удаления ---

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $dir && $deletePattern !== '') {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
    );
    foreach ($iterator as $fileInfo) {
        if ($fileInfo->isFile() && str_contains($fileInfo->getFilename(), $deletePattern)) {
            $deletePreview[] = $fileInfo->getPathname();
        }
    }

    if ($action === 'delete' && !empty($deletePreview)) {
        foreach ($deletePreview as $path) {
            unlink($path);
        }
        $message       = 'Удалено: ' . count($deletePreview) . ' файлов.';
        $messageType   = 'success';
        $deletePreview = [];
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Renamer</title>
</head>
<body>

    <h1>Массовое переименование</h1>

    <?php if ($message): ?>
        <div class="alert alert-<?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <label>Путь к папке:</label>
            <input type="text" name="dir" value="<?= htmlspecialchars($dir) ?>" placeholder="D:\Папка">

            <label>Найти:</label>
            <input type="text" name="find" value="<?= htmlspecialchars($find) ?>" placeholder="Найти">

            <label>Заменить на:</label>
            <input type="text" name="replace" value="<?= htmlspecialchars($replace) ?>" placeholder="Оставьте пустым чтобы удалить">

            <div class="checkboxes">
                <label>
                    <input type="checkbox" name="apply_to[]" value="folders" <?= in_array('folders', $applyTo) ? 'checked' : '' ?>> Папки
                </label>
                <label>
                    <input type="checkbox" name="apply_to[]" value="files" <?= in_array('files', $applyTo) ? 'checked' : '' ?>> Файлы
                </label>
                <label>
                    <input type="checkbox" name="recursive" <?= $recursive ? 'checked' : '' ?>> Включая подпапки
                </label>
            </div>

            <button type="submit" name="action" value="preview" class="btn btn-primary">Предпросмотр</button>

            <?php if (!empty($preview)): ?>
                <button type="submit" name="action" value="apply" class="btn btn-success">Применить</button>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">

        <h2>Удаление файлов</h2>
        
        <form method="POST">
            <label>Путь к папке:</label>
            <input type="text" name="dir" value="<?= htmlspecialchars($dir) ?>" placeholder="D:\Папка">

            <label>Удалить файлы содержащие:</label>
            <input type="text" name="delete_pattern" value="<?= htmlspecialchars($deletePattern) ?>" placeholder=".example.">

            <small style="color: #888; display: block; margin-top: -10px; margin-bottom: 15px;">
                Поиск выполняется во всех подпапках автоматически
            </small>

            <button type="submit" name="action" value="preview_delete" class="btn btn-primary">Предпросмотр</button>

            <?php if (!empty($deletePreview)): ?>
                <button type="submit" name="action" value="delete" class="btn btn-danger">Удалить</button>
            <?php endif; ?>
        </form>

        <?php if (!empty($deletePreview)): ?>
            <h2>Будет удалено (<?= count($deletePreview) ?> файлов):</h2>
            <?php foreach ($deletePreview as $path): ?>
                <div class="preview-item">
                    <span style="color: #d32f2f;"><?= htmlspecialchars($path) ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>


    <?php if (!empty($preview)): ?>
        <div class="card">
            <h2>Предпросмотр (<?= count($preview) ?> элементов):</h2>
            <?php foreach ($preview as $p): ?>
                <div class="preview-item">
                    <span class="old"><?= htmlspecialchars($p['old']) ?></span>
                    <span class="arrow">→</span>
                    <span class="new"><?= htmlspecialchars($p['new']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</body>
</html>

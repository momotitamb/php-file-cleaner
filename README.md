# PHP Local File Renamer and Cleaner

A simple web-based script for bulk renaming files and folders.

Простой веб-скрипт для массового переименования файлов и папок.

## Features / Возможности

- Bulk replacement of part of the name in files and/or folders
- Recursive mode — process files in all subfolders
- Delete files by name pattern
- Preview changes before applying
- Delete part of the name (leave the "Replace with" field empty)

- Массовая замена части имени у файлов и/или папок
- Рекурсивный режим — обработка файлов во всех подпапках
- Удаление файлов по части имени
- Предпросмотр изменений до применения
- Удаление части имени (оставить поле "Заменить на" пустым)

## Требования

- PHP 8.0+

## Setup

1. Copy `index.php` and `style.css` to any folder
2. Open terminal in that folder
3. Run the built-in server:

```
php -S localhost:8000
```

4. Open browser: `http://localhost:8000`

---

## Запуск

1. Скопируй файлы `index.php` и `style.css` в любую папку
2. Открой терминал в этой папке
3. Запусти встроенный сервер:

```
php -S localhost:8000
```

4. Открой браузер: `http://localhost:8000`

## Usage

**Renaming:**

1. Enter the full path to the folder (e.g. `D:\Photos`)
2. Enter the text to find in "Find" field
3. Enter the replacement text in "Replace with" (leave empty to delete that part)
4. Check "Folders", "Files", or both
5. Check "Include subfolders" for recursive mode
6. Click "Preview" to see the changes
7. Click "Apply" to rename

**Deleting:**

1. Enter the full path to the folder (search includes all subfolders automatically)
2. Enter the text pattern in "Delete files containing" field
3. Click "Preview" to see which files will be deleted
4. Click "Delete" to permanently remove them

---

## Использование

**Переименование:**

1. Введи полный путь к папке (например `D:\Фото`)
2. В поле "Найти" введи текст который нужно заменить
3. В поле "Заменить на" введи новый текст (или оставь пустым чтобы удалить часть имени)
4. Выбери "Папки", "Файлы" или оба
5. Отметь "Включая подпапки" для рекурсивного режима
6. Нажми "Предпросмотр" — увидишь список изменений
7. Нажми "Применить" чтобы переименовать

**Удаление файлов:**

1. Введи путь к папке (поиск выполняется во всех подпапках автоматически)
2. В поле "Удалить файлы содержащие" введи часть имени
3. Нажми "Предпросмотр" — увидишь список файлов
4. Нажми "Удалить" для безвозвратного удаления

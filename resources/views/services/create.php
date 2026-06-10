<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить услугу</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Добавить услугу</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="alert-error">
            <ul>
                <?php foreach ($errors as $field => $messages): ?>
                    <?php foreach ($messages as $message): ?>
                        <li><?= htmlspecialchars($message) ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
        
    <form action="/services" method="POST">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="title">Название услуги</label>
            <input type="text" name="title" id="title" value="<?= old('title', '') ?>" required placeholder="Введите название услуги">
        </div>
        
        <div class="form-group">
            <label for="content">Описание</label>
            <textarea name="content" id="content" required placeholder="Подробное описание услуги"><?= old('content', '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="theme_id">Тематика</label>
            <select name="theme_id" id="theme_id" required>
                <option value="">Выберите тематику</option>
                <?php foreach ($themes as $theme): ?>
                <option value="<?= $theme->id ?>" <?= old('theme_id') == $theme->id ? 'selected' : '' ?>><?= htmlspecialchars($theme->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="actions">
            <button type="submit" class="btn">Создать</button>
            <a href="/" class="btn-secondary">Отмена</a>
        </div>
    </form>
</body>
</html>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать услугу</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Редактировать услугу</h1>
    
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
        
    <form action="/services/update/<?= $service->id ?>" method="POST">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="title">Название услуги</label>
            <input type="text" name="title" id="title" value="<?= old('title', $service->title) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="content">Описание</label>
            <textarea name="content" id="content" required><?= old('content', $service->content) ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="theme_id">Тематика</label>
            <select name="theme_id" id="theme_id" required>
                <?php foreach ($themes as $theme): ?>
                <option value="<?= $theme->id ?>" <?= old('theme_id', $service->theme_id) == $theme->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($theme->name) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="actions">
            <button type="submit" class="btn">Сохранить</button>
            <a href="/" class="btn-secondary">Отмена</a>
        </div>
    </form>
</body>
</html>

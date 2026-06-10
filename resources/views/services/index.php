<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги Baltpoint</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Услуги Baltpoint</h1>

    <?php if (session('success')): ?>
        <div class="alert-success">
            <?= session('success') ?>
        </div>
    <?php endif; ?>

    <a href="/services/create" class="btn">Добавить услугу</a>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Услуга</th>
                <th>Тематика</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($services as $service): ?>
            <tr>
                <td><?= $service->id ?></td>
                <td><?= htmlspecialchars($service->title) ?></td>
                <td><span class="theme-badge"><?= htmlspecialchars($service->theme->name ?? '-') ?></span></td>
                <td><?= $service->created_at->format('d.m.Y') ?></td>
                <td class="actions">
                    <a href="/services/edit/<?= $service->id ?>" class="btn btn-sm">Редактировать</a>
                    <form action="/services/<?= $service->id ?>/delete" method="POST" class="form-inline" onsubmit="return confirm('Удалить?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

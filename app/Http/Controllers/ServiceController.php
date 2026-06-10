<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Theme;

class ServiceController
{
    public function index()
    {
        $services = Service::with('theme')->latest()->get();
        echo view('services.index', compact('services'));
    }

    public function create()
    {
        $themes = Theme::all();
        echo view('services.create', compact('themes'));
    }

    public function store()
    {
        if (!verifyCsrfToken($_POST['_token'] ?? '')) {
            abort(403, 'CSRF token mismatch');
        }
        
        $errors = [];
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        $themeId = $_POST['theme_id'] ?? '';
        
        if (empty($title)) {
            $errors['title'] = ['Название услуги обязательно'];
        } elseif (strlen($title) > 255) {
            $errors['title'] = ['Название слишком длинное'];
        }
        
        if (empty($content)) {
            $errors['content'] = ['Описание обязательно'];
        }
        
        if (empty($themeId)) {
            $errors['theme_id'] = ['Тематика обязательна'];
        } elseif (!Theme::find($themeId)) {
            $errors['theme_id'] = ['Выбранная тематика не существует'];
        }
        
        if (!empty($errors)) {
            echo view('services.create', [
                'themes' => Theme::all(),
                'errors' => $errors,
                'old_input' => $_POST,
            ]);
            return;
        }
        
        Service::create([
            'title' => $title,
            'content' => $content,
            'theme_id' => (int)$themeId,
        ]);
        
        $_SESSION['flash']['success'] = 'Услуга создана';
        redirect('/');
    }

    public function edit(string $id)
    {
        if (!is_numeric($id) || $id <= 0) {
            abort(404);
        }
        $service = Service::findOrFail((int)$id);
        $themes = Theme::all();
        echo view('services.edit', compact('service', 'themes'));
    }

    public function update(string $id)
    {
        if (!is_numeric($id) || $id <= 0) {
            abort(404);
        }
        
        if (!verifyCsrfToken($_POST['_token'] ?? '')) {
            abort(403, 'CSRF token mismatch');
        }
        
        $errors = [];
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        $themeId = $_POST['theme_id'] ?? '';
        
        if (empty($title)) {
            $errors['title'] = ['Название услуги обязательно'];
        } elseif (strlen($title) > 255) {
            $errors['title'] = ['Название слишком длинное'];
        }
        
        if (empty($content)) {
            $errors['content'] = ['Описание обязательно'];
        }
        
        if (empty($themeId)) {
            $errors['theme_id'] = ['Тематика обязательна'];
        } elseif (!Theme::find($themeId)) {
            $errors['theme_id'] = ['Выбранная тематика не существует'];
        }
        
        if (!empty($errors)) {
            $service = Service::find((int)$id);
            if (!$service) {
                abort(404);
            }
            echo view('services.edit', [
                'service' => $service,
                'themes' => Theme::all(),
                'errors' => $errors,
                'old_input' => $_POST,
            ]);
            return;
        }
        
        $service = Service::findOrFail((int)$id);
        $service->update([
            'title' => $title,
            'content' => $content,
            'theme_id' => (int)$themeId,
        ]);
        
        $_SESSION['flash']['success'] = 'Услуга обновлена';
        redirect('/');
    }

    public function destroy(string $id)
    {
        if (!is_numeric($id) || $id <= 0) {
            abort(404);
        }
        
        if (!verifyCsrfToken($_POST['_token'] ?? '')) {
            abort(403, 'CSRF token mismatch');
        }
        
        $service = Service::findOrFail((int)$id);
        $service->delete();
        $_SESSION['flash']['success'] = 'Услуга удалена';
        redirect('/');
    }
}

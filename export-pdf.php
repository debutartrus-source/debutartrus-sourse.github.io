<?php
require_once 'includes/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$slug = $_GET['slug'] ?? '';

if (!$slug) {
    die('Не указан проект');
}

$project = new Project();
$projectData = $project->getBySlug($slug);

if (!$projectData) {
    die('Проект не найден');
}

$templateData = $db->fetchOne(
    "SELECT * FROM templates WHERE id = ? OR template_id = ?",
    [$projectData['template_id'], $projectData['template_id']]
);

if (!$templateData) {
    die('Шаблон не найден');
}

// Генерируем HTML
$renderer = new TemplateRenderer();
$html = $renderer->render($templateData, $projectData['data'], $projectData['colors']);

// Упрощаем HTML для PDF (убираем сложные стили и заменяем иконки)
$html = preg_replace('/style="[^"]*"/', '', $html); // Убираем инлайн стили
$html = preg_replace('/class="[^"]*"/', '', $html); // Убираем классы

// Заменяем эмодзи на текст
$replacements = [
    '📱' => 'Телефон: ',
    '✉️' => 'Email: ',
    '🌐' => 'Сайт: ',
    '✈️' => 'Telegram: ',
    '📸' => 'Instagram: ',
    '🐙' => 'GitHub: ',
    '💼' => 'LinkedIn: ',
    '📍' => 'Адрес: ',
    '🔗' => 'Ссылка: ',
];

$html = str_replace(array_keys($replacements), array_values($replacements), $html);

// Оборачиваем в простой HTML
$fullHtml = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>' . htmlspecialchars($projectData['project_name'] ?? 'Резюме') . '</title>
    <style>
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            padding: 30px;
            line-height: 1.6;
            color: #333;
        }
        h1 { font-size: 28px; margin-bottom: 10px; }
        h2 { font-size: 22px; margin-bottom: 10px; color: #555; }
        .section { margin-bottom: 25px; }
        .section-title { 
            font-size: 18px; 
            font-weight: bold; 
            margin-bottom: 15px; 
            border-bottom: 2px solid #8B5CF6;
            padding-bottom: 5px;
        }
        .contact-item { margin-bottom: 5px; }
        .skills { display: flex; flex-wrap: wrap; gap: 8px; }
        .skill {
            background: #f0f0f0;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
        }
        .experience-item { margin-bottom: 10px; }
    </style>
</head>
<body>';

// Добавляем имя и должность
$fullHtml .= '<h1>' . htmlspecialchars($projectData['data']['fullname'] ?? 'Имя не указано') . '</h1>';
$fullHtml .= '<h2>' . htmlspecialchars($projectData['data']['position'] ?? 'Должность') . '</h2>';

// Контакты
if (!empty($projectData['data']['contacts'])) {
    $fullHtml .= '<div class="section">';
    $fullHtml .= '<div class="section-title">Контакты</div>';
    $contacts = is_array($projectData['data']['contacts'])
        ? $projectData['data']['contacts']
        : explode("\n", $projectData['data']['contacts']);
    foreach ($contacts as $contact) {
        if (!empty(trim($contact))) {
            $fullHtml .= '<div class="contact-item">' . htmlspecialchars(trim($contact)) . '</div>';
        }
    }
    $fullHtml .= '</div>';
}

// Телефон (если есть отдельно)
if (!empty($projectData['data']['phone'])) {
    $fullHtml .= '<div class="contact-item">Телефон: ' . htmlspecialchars($projectData['data']['phone']) . '</div>';
}

// Email (если есть отдельно)
if (!empty($projectData['data']['email'])) {
    $fullHtml .= '<div class="contact-item">Email: ' . htmlspecialchars($projectData['data']['email']) . '</div>';
}

// Навыки
if (!empty($projectData['data']['skills']) && is_array($projectData['data']['skills'])) {
    $fullHtml .= '<div class="section">';
    $fullHtml .= '<div class="section-title">Навыки</div>';
    $fullHtml .= '<div class="skills">';
    foreach ($projectData['data']['skills'] as $skill) {
        if (!empty($skill)) {
            $fullHtml .= '<span class="skill">' . htmlspecialchars($skill) . '</span>';
        }
    }
    $fullHtml .= '</div></div>';
}

// О себе
if (!empty($projectData['data']['summary'])) {
    $fullHtml .= '<div class="section">';
    $fullHtml .= '<div class="section-title">О себе</div>';
    $fullHtml .= '<p>' . nl2br(htmlspecialchars($projectData['data']['summary'])) . '</p>';
    $fullHtml .= '</div>';
}

// Опыт работы
if (!empty($projectData['data']['experience']) && is_array($projectData['data']['experience'])) {
    $fullHtml .= '<div class="section">';
    $fullHtml .= '<div class="section-title">Опыт работы</div>';
    foreach ($projectData['data']['experience'] as $exp) {
        if (!empty($exp)) {
            $fullHtml .= '<div class="experience-item">• ' . htmlspecialchars($exp) . '</div>';
        }
    }
    $fullHtml .= '</div>';
}

// Образование
if (!empty($projectData['data']['education']) && is_array($projectData['data']['education'])) {
    $fullHtml .= '<div class="section">';
    $fullHtml .= '<div class="section-title">Образование</div>';
    foreach ($projectData['data']['education'] as $edu) {
        if (!empty($edu)) {
            $fullHtml .= '<div class="experience-item">• ' . htmlspecialchars($edu) . '</div>';
        }
    }
    $fullHtml .= '</div>';
}

$fullHtml .= '</body></html>';

try {
    $options = new Options();
    $options->set('defaultFont', 'DejaVu Sans');
    $options->set('isRemoteEnabled', false);
    $options->set('isHtml5ParserEnabled', true);

    // Создаем временную папку, если её нет
    $tempDir = __DIR__ . '/temp';
    if (!file_exists($tempDir)) {
        mkdir($tempDir, 0777, true);
    }
    $options->set('tempDir', $tempDir);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($fullHtml);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Отправляем PDF пользователю
    $dompdf->stream($projectData['project_slug'] . '.pdf', array('Attachment' => 1));
} catch (Exception $e) {
    echo "<h3>Ошибка при создании PDF:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Попробуйте упрощенную версию:</p>";
    echo '<a href="?slug=' . $slug . '&simple=1">Упрощенный PDF</a>';
}

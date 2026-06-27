<?php
require_once 'includes/config.php';

header('Content-Type: text/html; charset=utf-8');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo '<div style="padding: 40px; text-align: center; color: #f72585;">Ошибка: нет данных</div>';
    exit;
}

try {
    // Получаем шаблон из БД
    $template = $db->fetchOne(
        "SELECT * FROM templates WHERE template_id = ?",
        [$input['template_id']]
    );

    if (!$template) {
        echo '<div style="padding: 40px; text-align: center; color: #f72585;">Шаблон не найден</div>';
        exit;
    }

    $renderer = new TemplateRenderer();
    $html = $renderer->render($template, $input['data'] ?? []);

    // Оборачиваем в полный HTML документ
    echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($input['project_name'] ?? 'Превью') . '</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: ' . ($template['default_font'] ?? 'Arial') . ', sans-serif;
            background: #f5f5f5;
            padding: 40px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .business-card { max-width: 500px; width: 100%; background: white; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; }
        .card-header { padding: 40px 30px; text-align: center; }
        .card-body { padding: 30px; }
        .contact-item { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
        .icon { font-size: 20px; min-width: 30px; text-align: center; }
        .skills-section { margin-top: 25px; }
        .skills { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .skill-tag { padding: 5px 15px; border-radius: 20px; color: white; font-size: 13px; }
        .resume { max-width: 800px; width: 100%; background: white; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); overflow: hidden; }
        .resume-header { padding: 50px 40px; text-align: center; }
        .resume-content { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; padding: 40px; }
        .left-column { background: #f7fafc; padding: 30px; border-radius: 12px; }
        .section { margin-bottom: 30px; }
        .section h3 { margin-bottom: 15px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .array-item { background: #f7fafc; padding: 12px 15px; margin: 8px 0; border-radius: 8px; border-left: 3px solid; }
        @media (max-width: 768px) { .resume-content { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    ' . $html . '
</body>
</html>';
} catch (Exception $e) {
    echo '<div style="padding: 40px; text-align: center; color: #f72585;">Ошибка: ' . htmlspecialchars($e->getMessage()) . '</div>';
}

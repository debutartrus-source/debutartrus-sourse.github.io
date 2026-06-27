<?php
require_once 'includes/config.php';

$templateId = $_GET['id'] ?? '';

$template = $db->fetchOne(
    "SELECT * FROM templates WHERE template_id = ? AND is_active = 1",
    [$templateId]
);

if (!$template) {
    header('Location: index.php');
    exit;
}

// Тестовые данные
$testData = [
    'business-card' => [
        'fullname' => 'Анна Смирнова',
        'position' => 'Графический дизайнер',
        'company' => 'Creative Studio',
        'phone' => '+7 (999) 123-45-67',
        'email' => 'anna@creative.ru'
    ],
    'resume' => [
        'fullname' => 'Анна Смирнова',
        'position' => 'Графический дизайнер',
        'summary' => 'Креативный дизайнер с 5-летним опытом работы.',
        'skills' => ['Photoshop', 'Illustrator', 'Figma']
    ]
];

$data = $template['type'] == 'business-card' ? $testData['business-card'] : $testData['resume'];
$renderer = new TemplateRenderer();
$html = $renderer->render($template, $data);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($template['name']); ?> - предпросмотр</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .preview-container {
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .preview-header {
            padding: 20px;
            background: linear-gradient(135deg, #8B5CF6, #EC4899);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 10px 24px;
            background: white;
            color: #8B5CF6;
            text-decoration: none;
            border-radius: 9999px;
            font-weight: 600;
            transition: transform 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .preview-content {
            padding: 40px;
        }
    </style>
</head>

<body>
    <div class="preview-container">
        <div class="preview-header">
            <h1><?php echo htmlspecialchars($template['name']); ?></h1>
            <a href="constructor.php?template=<?php echo $template['template_id']; ?>" class="btn">
                Использовать этот шаблон
            </a>
        </div>
        <div class="preview-content">
            <?php echo $html; ?>
        </div>
    </div>
</body>

</html>
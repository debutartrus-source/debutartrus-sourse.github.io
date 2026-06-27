<?php
require_once 'includes/config.php';

// Проверка авторизации
if (!$user->isAuthenticated()) {
    header('Location: login.php');
    exit;
}

$currentUser = $user->getCurrentUser();
$projectObj = new Project();

$editId = $_GET['edit'] ?? null;
$editProject = null;

// Если редактируем существующий проект
if ($editId) {
    $editProject = $projectObj->getById($editId);
    if (!$editProject || $editProject['user_id'] != $currentUser['id']) {
        header('Location: profile.php?action=projects');
        exit;
    }
}

// Получаем все шаблоны из БД
$templates = [
    'business-card' => [],
    'resume' => []
];

$templatesData = $db->fetchAll(
    "SELECT * FROM templates WHERE is_active = 1 ORDER BY type, popularity DESC"
);

foreach ($templatesData as $t) {
    $templates[$t['type']][] = $t;
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конструктор - CVortex</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="/assets/images/favicon/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon/favicon.svg" />
<link rel="shortcut icon" href="/assets/images/favicon/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon/apple-touch-icon.png" />
<link rel="manifest" href="/assets/images/favicon/site.webmanifest" />
<!-- Open Graph для соцсетей и поисковиков -->
<meta property="og:title" content="CVortex — конструктор визиток и резюме">
<meta property="og:description" content="Создайте профессиональную визитку или резюме онлайн бесплатно. 20+ шаблонов, экспорт в PDF, личный кабинет.">
<meta property="og:image" content="https://cvortex.ru/assets/images/og-preview.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="https://cvortex.ru">
<meta property="og:type" content="website">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #8B5CF6;
            --primary-dark: #7C3AED;
            --primary-light: #A78BFA;
            --secondary: #EC4899;
            --accent: #06B6D4;
            --dark: #0F172A;
            --darker: #020617;
            --light: #F8FAFC;
            --gray: #94A3B8;

            --gradient-1: linear-gradient(135deg, #8B5CF6, #EC4899);
            --gradient-2: linear-gradient(45deg, #0F172A, #1E293B);

            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-full: 9999px;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--darker);
            color: var(--light);
            min-height: 100vh;
            padding: 20px;
        }

        /* Фон */
        .noise-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(236, 72, 153, 0.1) 0%, transparent 50%);
            z-index: -1;
        }

        .grid-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(139, 92, 246, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(139, 92, 246, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -1;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
        }

        /* Шапка */
        .header {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-full);
            padding: 16px 32px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            transform: rotate(45deg);
            transition: transform 0.5s ease;
        }

        .logo:hover .logo-icon {
            transform: rotate(405deg);
        }

        .logo-text {
            font-family: 'Syne', sans-serif;
            font-size: 24px;
            font-weight: 700;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-name {
            color: var(--light);
        }

        .btn {
            padding: 10px 20px;
            border-radius: var(--radius-full);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-outline {
            border: 1px solid rgba(139, 92, 246, 0.5);
            color: var(--light);
            background: transparent;
        }

        .btn-outline:hover {
            background: rgba(139, 92, 246, 0.1);
        }

        .btn-primary {
            background: var(--gradient-1);
            color: white;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        /* Основной конструктор */
        .constructor {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-xl);
            padding: 40px;
            box-shadow: var(--shadow-xl);
        }

        .constructor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .constructor-header h1 {
            font-size: 32px;
            font-family: 'Syne', sans-serif;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Вкладки */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(139, 92, 246, 0.2);
            padding-bottom: 15px;
        }

        .tab {
            padding: 10px 25px;
            border-radius: var(--radius-full);
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            background: transparent;
            color: var(--gray);
            border: 1px solid transparent;
        }

        .tab:hover {
            border-color: var(--primary);
            color: var(--light);
        }

        .tab.active {
            background: var(--gradient-1);
            color: white;
        }

        /* Сетка шаблонов */
        .templates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .template-card {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-lg);
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .template-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 0 30px rgba(139, 92, 246, 0.3);
        }

        .template-card.selected {
            border-color: var(--primary);
            background: rgba(139, 92, 246, 0.1);
        }

        .template-card i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .template-card h3 {
            font-size: 16px;
            color: var(--light);
            margin-bottom: 5px;
        }

        .template-card p {
            font-size: 12px;
            color: var(--gray);
        }

        .template-badge {
            display: inline-block;
            padding: 4px 8px;
            background: var(--gradient-1);
            border-radius: var(--radius-full);
            font-size: 10px;
            color: white;
            margin-top: 10px;
        }

        /* Форма */
        .form-section {
            margin: 30px 0;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .form-header h2 {
            font-size: 24px;
            font-family: 'Syne', sans-serif;
            color: var(--light);
        }

        .preview-controls {
            display: flex;
            gap: 8px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--light);
            font-weight: 500;
        }

        .form-label i {
            color: var(--primary);
            margin-right: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: var(--radius-md);
            color: var(--light);
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
        }

        .form-control::placeholder {
            color: var(--gray);
            opacity: 0.5;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        /* Массивы полей */
        .array-field {
            background: rgba(15, 23, 42, 0.8);
            border-radius: var(--radius-md);
            padding: 20px;
        }

        .array-items {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 15px;
        }

        .array-item {
            display: flex;
            gap: 10px;
            align-items: center;
            background: rgba(0, 0, 0, 0.3);
            padding: 10px;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(139, 92, 246, 0.2);
        }

        .array-item input {
            flex: 1;
        }

        .btn-add {
            width: 100%;
            padding: 12px;
            background: rgba(139, 92, 246, 0.2);
            color: var(--light);
            border: 1px dashed var(--primary);
            border-radius: var(--radius-md);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-add:hover {
            background: rgba(139, 92, 246, 0.3);
        }

        .btn-remove {
            padding: 8px 12px;
            background: rgba(236, 72, 153, 0.2);
            color: var(--secondary);
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-remove:hover {
            background: rgba(236, 72, 153, 0.3);
        }

        /* Кнопки действий */
        .actions {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .btn-primary.large {
            flex: 1;
            padding: 16px 32px;
            font-size: 16px;
            font-weight: 600;
        }

        .btn-danger {
            background: rgba(236, 72, 153, 0.2);
            color: var(--secondary);
            border: 1px solid var(--secondary);
            padding: 16px 32px;
            border-radius: var(--radius-full);
            text-decoration: none;
            text-align: center;
            font-weight: 600;
        }

        .btn-danger:hover {
            background: var(--secondary);
            color: white;
        }

        /* Preview Section */
        .preview-section {
            margin-top: 40px;
            padding: 30px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: var(--radius-xl);
        }

        .preview-section h3 {
            margin-bottom: 20px;
            color: var(--light);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .preview-container {
            position: relative;
            min-height: 600px;
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .preview-loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.9);
            padding: 15px 30px;
            border-radius: var(--radius-full);
            color: var(--dark);
            display: none;
            align-items: center;
            gap: 10px;
            z-index: 1000;
        }

        #preview-frame {
            width: 100%;
            height: 600px;
            border: none;
            background: white;
            transition: all 0.3s;
        }

        #preview-frame.mobile {
            max-width: 375px;
            margin: 0 auto;
            display: block;
        }

        #preview-frame.tablet {
            max-width: 768px;
            margin: 0 auto;
            display: block;
        }

        /* Настройки приватности */
        .privacy-settings {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 20px 0;
            padding: 20px;
            background: rgba(15, 23, 42, 0.8);
            border-radius: var(--radius-md);
        }

        .privacy-settings label {
            color: var(--light);
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .privacy-settings input[type="radio"] {
            accent-color: var(--primary);
            width: 18px;
            height: 18px;
        }

        /* Уведомления */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            background: var(--dark);
            border-left: 4px solid var(--primary);
            border-radius: var(--radius-md);
            color: var(--light);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
            z-index: 1000;
            box-shadow: var(--shadow-xl);
        }

        .notification.success {
            border-left-color: #10B981;
        }

        .notification.error {
            border-left-color: var(--secondary);
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .user-menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            .tabs {
                flex-wrap: wrap;
            }

            .privacy-settings {
                flex-direction: column;
                align-items: flex-start;
            }
        }
        /* ===== МОБИЛЬНАЯ АДАПТАЦИЯ ===== */
@media (max-width: 768px) {
    /* Общие настройки */
    .container {
        padding: 0 15px;
    }
    
    /* Шапка */
    .header {
        flex-direction: column;
        gap: 15px;
        padding: 15px 20px;
        border-radius: 20px;
    }
    
    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }
    
    .btn {
        padding: 8px 16px;
        font-size: 13px;
    }
}

/* Для очень маленьких экранов */
@media (max-width: 480px) {
    .project-meta {
        flex-direction: column;
        gap: 5px;
    }
    
    .project-actions {
        flex-direction: column;
    }
    
    .btn-sm {
        width: 100%;
        justify-content: center;
    }
}
    </style>
    
<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=107284975', 'ym');

    ym(107284975, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/107284975" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->



</head>

<body>
    <div class="noise-bg"></div>
    <div class="grid-bg"></div>

    <div class="container">
        <!-- Шапка -->
        <div class="header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <span class="logo-text">CVortex</span>
            </div>
            <div class="user-menu">
                <span class="user-name">
                    <i class="fas fa-user"></i>
<?php echo htmlspecialchars($currentUser['full_name'] ?? $currentUser['username'] ?? 'Пользователь'); ?>                </span>
                <a href="profile.php" class="btn btn-outline">
                    <i class="fas fa-folder"></i> Мои проекты
                </a>
                <a href="logout.php" class="btn btn-outline">
                    <i class="fas fa-sign-out-alt"></i> Выйти
                </a>
            </div>
        </div>

        <!-- Конструктор -->
        <div class="constructor">
            <div class="constructor-header">
                <h1>
                    <i class="fas fa-pencil-alt"></i>
                    <?php echo $editProject ? 'Редактирование проекта' : 'Создание нового проекта'; ?>
                </h1>
            </div>

            <input type="hidden" id="edit-id" value="<?php echo $editProject['id'] ?? ''; ?>">

            <!-- Название проекта -->
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-heading"></i>
                    Название проекта
                </label>
                <input type="text" id="projectName" class="form-control"
                    placeholder="Например: Мое резюме 2024"
                    value="<?php echo htmlspecialchars($editProject['project_name'] ?? ''); ?>">
            </div>

            <!-- Вкладки -->
            <div class="tabs">
                <div class="tab <?php echo (!$editProject || $editProject['type'] == 'business-card') ? 'active' : ''; ?>"
                    onclick="switchType('business-card')" id="tab-business">
                    <i class="fas fa-id-card"></i> Визитка
                </div>
                <div class="tab <?php echo ($editProject && $editProject['type'] == 'resume') ? 'active' : ''; ?>"
                    onclick="switchType('resume')" id="tab-resume">
                    <i class="fas fa-file-alt"></i> Резюме
                </div>
            </div>

            <!-- Шаблоны визиток -->
            <div id="business-templates" class="templates-grid"
                style="display: <?php echo (!$editProject || $editProject['type'] == 'business-card') ? 'grid' : 'none'; ?>">
                <?php foreach ($templates['business-card'] as $template): ?>
                    <div class="template-card <?php echo ($editProject && $editProject['template_id'] == $template['id']) ? 'selected' : ''; ?>"
                        data-template-id="<?php echo $template['template_id']; ?>"
                        onclick="selectTemplate('<?php echo $template['template_id']; ?>', 'business-card')">
                        <i class="fas fa-id-card"></i>
                        <h3><?php echo htmlspecialchars($template['name']); ?></h3>
                        <p><?php echo htmlspecialchars($template['description'] ?? ''); ?></p>
                        <?php if ($template['is_premium']): ?>
                            <span class="template-badge">PREMIUM</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Шаблоны резюме -->
            <div id="resume-templates" class="templates-grid"
                style="display: <?php echo ($editProject && $editProject['type'] == 'resume') ? 'grid' : 'none'; ?>">
                <?php foreach ($templates['resume'] as $template): ?>
                    <div class="template-card <?php echo ($editProject && $editProject['template_id'] == $template['id']) ? 'selected' : ''; ?>"
                        data-template-id="<?php echo $template['template_id']; ?>"
                        onclick="selectTemplate('<?php echo $template['template_id']; ?>', 'resume')">
                        <i class="fas fa-file-alt"></i>
                        <h3><?php echo htmlspecialchars($template['name']); ?></h3>
                        <p><?php echo htmlspecialchars($template['description'] ?? ''); ?></p>
                        <?php if ($template['is_premium']): ?>
                            <span class="template-badge">PREMIUM</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Форма данных -->
            <div class="form-section" id="form-section" style="display: none;">
                <div class="form-header">
                    <h2>
                        <i class="fas fa-edit"></i>
                        Заполните данные
                    </h2>
                    <div class="preview-controls">
                        <button class="btn btn-outline btn-sm" onclick="updatePreview()">
                            <i class="fas fa-sync-alt"></i> Обновить
                        </button>
                        <button class="btn btn-outline btn-sm" onclick="setPreviewSize('desktop')">
                            <i class="fas fa-desktop"></i>
                        </button>
                        <button class="btn btn-outline btn-sm" onclick="setPreviewSize('tablet')">
                            <i class="fas fa-tablet-alt"></i>
                        </button>
                        <button class="btn btn-outline btn-sm" onclick="setPreviewSize('mobile')">
                            <i class="fas fa-mobile-alt"></i>
                        </button>
                    </div>
                </div>
                <div id="dynamic-form"></div>
            </div>

            <!-- Настройки приватности -->
            <div class="privacy-settings">
                <label>
                    <input type="radio" name="privacy" value="1" <?php echo (!$editProject || $editProject['is_public'] == 1) ? 'checked' : ''; ?>>
                    <i class="fas fa-globe"></i> Публичный — доступен всем по ссылке
                </label>
                <label>
                    <input type="radio" name="privacy" value="0" <?php echo ($editProject && $editProject['is_public'] == 0) ? 'checked' : ''; ?>>
                    <i class="fas fa-lock"></i> Приватный — только для вас
                </label>
            </div>

            <!-- Кнопки действий -->
            <div class="actions">
                <button class="btn-primary large" onclick="saveProject()">
                    <i class="fas fa-save"></i>
                    <?php echo $editProject ? 'Сохранить изменения' : 'Создать проект'; ?>
                </button>
                <a href="profile.php?action=projects" class="btn-danger">
                    <i class="fas fa-times"></i>
                    Отмена
                </a>
            </div>

            <!-- Секция предпросмотра -->
            <div class="preview-section" id="preview-section" style="display: none;">
                <h3>
                    <i class="fas fa-eye" style="color: var(--primary);"></i>
                    Предпросмотр
                </h3>
                <div class="preview-container">
                    <div class="preview-loading" id="preview-loading">
                        <i class="fas fa-spinner fa-spin"></i> Загрузка...
                    </div>
                    <iframe id="preview-frame" srcdoc="<div style='display: flex; align-items: center; justify-content: center; height: 100%; color: #666; font-family: Arial;'>Выберите шаблон и заполните данные</div>"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ==================== ГЛОБАЛЬНЫЕ ПЕРЕМЕННЫЕ ====================
        let currentType = '<?php echo $editProject ? $editProject['type'] : 'business-card'; ?>';
        let selectedTemplate = '<?php echo $editProject ? $editProject['template_id'] : ''; ?>';
        let projectData = <?php echo $editProject ? json_encode($editProject['data']) : '{}'; ?>;
        let previewTimeout;

        // ==================== РАСШИРЕННЫЕ НАБОРЫ ПОЛЕЙ ====================
        const fieldDefinitions = {
            // Личная информация
            fullname: {
                label: 'ФИО',
                icon: 'fa-user',
                type: 'text',
                placeholder: 'Иванов Иван Иванович'
            },
            position: {
                label: 'Должность',
                icon: 'fa-briefcase',
                type: 'text',
                placeholder: 'Frontend Developer'
            },
            birthdate: {
                label: 'Дата рождения',
                icon: 'fa-calendar',
                type: 'text',
                placeholder: '01.01.1990'
            },
            nationality: {
                label: 'Гражданство',
                icon: 'fa-flag',
                type: 'text',
                placeholder: 'Россия'
            },
            city: {
                label: 'Город',
                icon: 'fa-city',
                type: 'text',
                placeholder: 'Москва'
            },

            // Контакты
            phone: {
                label: 'Телефон',
                icon: 'fa-phone',
                type: 'tel',
                placeholder: '+7 (999) 123-45-67'
            },
            email: {
                label: 'Email',
                icon: 'fa-envelope',
                type: 'email',
                placeholder: 'ivan@example.com'
            },
            website: {
                label: 'Сайт',
                icon: 'fa-globe',
                type: 'url',
                placeholder: 'https://example.com'
            },

            // Социальные сети
            telegram: {
                label: 'Telegram',
                icon: 'fa-telegram',
                type: 'text',
                placeholder: '@username'
            },
            instagram: {
                label: 'Instagram',
                icon: 'fa-instagram',
                type: 'text',
                placeholder: '@username'
            },
            linkedin: {
                label: 'LinkedIn',
                icon: 'fa-linkedin',
                type: 'text',
                placeholder: 'linkedin.com/in/username'
            },
            github: {
                label: 'GitHub',
                icon: 'fa-github',
                type: 'text',
                placeholder: 'github.com/username'
            },
            behance: {
                label: 'Behance',
                icon: 'fa-behance',
                type: 'text',
                placeholder: 'behance.net/username'
            },

            // Профессиональное
            company: {
                label: 'Компания',
                icon: 'fa-building',
                type: 'text',
                placeholder: 'ООО Пример'
            },
            summary: {
                label: 'О себе',
                icon: 'fa-user-circle',
                type: 'textarea',
                placeholder: 'Расскажите о себе...'
            },

            // Массивы
            skills: {
                label: 'Навыки',
                icon: 'fa-code',
                type: 'array',
                itemLabel: 'навык'
            },
            languages: {
                label: 'Языки',
                icon: 'fa-language',
                type: 'array',
                itemLabel: 'язык'
            },
            experience: {
                label: 'Опыт работы',
                icon: 'fa-history',
                type: 'array',
                itemLabel: 'место работы'
            },
            education: {
                label: 'Образование',
                icon: 'fa-graduation-cap',
                type: 'array',
                itemLabel: 'учебное заведение'
            },
            certificates: {
                label: 'Сертификаты',
                icon: 'fa-certificate',
                type: 'array',
                itemLabel: 'сертификат'
            },
            projects: {
                label: 'Проекты',
                icon: 'fa-folder',
                type: 'array',
                itemLabel: 'проект'
            },
            publications: {
                label: 'Публикации',
                icon: 'fa-book',
                type: 'array',
                itemLabel: 'публикация'
            },
            achievements: {
                label: 'Достижения',
                icon: 'fa-trophy',
                type: 'array',
                itemLabel: 'достижение'
            },
            awards: {
                label: 'Награды',
                icon: 'fa-award',
                type: 'array',
                itemLabel: 'награда'
            }
        };

        // Наборы полей для разных шаблонов
        const templateFields = {
            'business-card-1': ['fullname', 'position', 'company', 'phone', 'email', 'website', 'address', 'telegram'],
            'business-card-2': ['fullname', 'position', 'company', 'phone', 'email', 'skills', 'languages'],
            'business-card-3': ['fullname', 'position', 'company', 'phone', 'email', 'instagram', 'telegram', 'github'],
            'business-card-4': ['fullname', 'position', 'company', 'phone', 'email', 'address', 'achievements'],
            'business-card-5': ['fullname', 'position', 'company', 'phone', 'email', 'github', 'linkedin', 'skills', 'projects'],

            'resume-1': ['fullname', 'position', 'birthdate', 'city', 'summary', 'experience', 'education', 'skills', 'languages', 'contacts', 'phone', 'email'],
            'resume-2': ['fullname', 'position', 'summary', 'experience', 'education', 'skills', 'portfolio', 'projects', 'certificates'],
            'resume-3': ['fullname', 'position', 'summary', 'experience', 'education', 'skills', 'languages', 'achievements'],
            'resume-4': ['fullname', 'position', 'summary', 'experience', 'education', 'skills', 'certificates', 'awards'],
            'resume-5': ['fullname', 'position', 'summary', 'experience', 'education', 'skills', 'publications', 'conferences'],
            'resume-6': ['fullname', 'position', 'summary', 'experience', 'education', 'skills', 'achievements', 'awards']
        };

        // ==================== УПРАВЛЕНИЕ ТИПАМИ И ШАБЛОНАМИ ====================
        function switchType(type) {
            currentType = type;

            document.getElementById('tab-business').classList.remove('active');
            document.getElementById('tab-resume').classList.remove('active');
            document.getElementById('tab-' + type).classList.add('active');

            document.getElementById('business-templates').style.display = type === 'business-card' ? 'grid' : 'none';
            document.getElementById('resume-templates').style.display = type === 'resume' ? 'grid' : 'none';

            selectedTemplate = '';
            document.querySelectorAll('.template-card').forEach(c => c.classList.remove('selected'));
            document.getElementById('form-section').style.display = 'none';
            document.getElementById('preview-section').style.display = 'none';
        }

        function selectTemplate(templateId, type) {
            selectedTemplate = templateId;

            document.querySelectorAll('.template-card').forEach(c => c.classList.remove('selected'));
            document.querySelector(`[data-template-id="${templateId}"]`).classList.add('selected');

            document.getElementById('form-section').style.display = 'block';
            document.getElementById('preview-section').style.display = 'block';

            generateForm(templateId);
            setTimeout(updatePreview, 500);
        }

        // ==================== ГЕНЕРАЦИЯ ФОРМЫ ====================
        function generateForm(templateId) {
            const fields = templateFields[templateId] || ['fullname', 'position', 'phone', 'email'];

            let html = '<div class="form-grid">';

            fields.forEach(field => {
                const def = fieldDefinitions[field] || {
                    label: field,
                    icon: 'fa-tag',
                    type: 'text',
                    placeholder: field
                };

                const value = projectData[field] || '';

                if (def.type === 'array') {
                    const arrayValues = Array.isArray(value) ? value : [];
                    html += `
                        <div class="form-group full-width">
                            <label class="form-label">
                                <i class="fas ${def.icon}"></i>
                                ${def.label}
                            </label>
                            <div class="array-field">
                                <div class="array-items" id="array-${field}">
                                    ${arrayValues.map(v => `
                                        <div class="array-item">
                                            <input type="text" class="form-control" name="${field}[]" value="${v.replace(/"/g, '&quot;')}" placeholder="${def.itemLabel || 'значение'}">
                                            <button type="button" class="btn-remove" onclick="this.parentElement.remove(); updatePreviewDelayed();">×</button>
                                        </div>
                                    `).join('')}
                                </div>
                                <button type="button" class="btn-add" onclick="addArrayItem('${field}')">
                                    <i class="fas fa-plus"></i> Добавить ${def.itemLabel || 'элемент'}
                                </button>
                            </div>
                        </div>
                    `;
                } else if (def.type === 'textarea') {
                    html += `
                        <div class="form-group full-width">
                            <label class="form-label">
                                <i class="fas ${def.icon}"></i>
                                ${def.label}
                            </label>
                            <textarea class="form-control" name="${field}" placeholder="${def.placeholder}">${value}</textarea>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas ${def.icon}"></i>
                                ${def.label}
                            </label>
                            <input type="${def.type}" class="form-control" name="${field}" value="${value.toString().replace(/"/g, '&quot;')}" placeholder="${def.placeholder}">
                        </div>
                    `;
                }
            });

            html += '</div>';
            document.getElementById('dynamic-form').innerHTML = html;

            setupAutoPreview();
        }

        // ==================== УПРАВЛЕНИЕ МАССИВАМИ ====================
        function addArrayItem(field) {
            const container = document.getElementById(`array-${field}`);
            const item = document.createElement('div');
            item.className = 'array-item';
            item.innerHTML = `
                <input type="text" class="form-control" name="${field}[]" placeholder="Новый элемент">
                <button type="button" class="btn-remove" onclick="this.parentElement.remove(); updatePreviewDelayed();">×</button>
            `;
            container.appendChild(item);
            updatePreviewDelayed();
        }

        // ==================== СБОР ДАННЫХ ФОРМЫ ====================
        function collectFormData() {
            const data = {};
            const form = document.getElementById('dynamic-form');

            if (!form) return data;

            form.querySelectorAll('input:not([name$="[]"]), textarea, select').forEach(input => {
                if (input.name) {
                    data[input.name] = input.value;
                }
            });

            form.querySelectorAll('.array-field').forEach(field => {
                const inputs = field.querySelectorAll('input[name$="[]"]');
                if (inputs.length > 0) {
                    const fieldName = inputs[0].name.replace('[]', '');
                    data[fieldName] = Array.from(inputs).map(i => i.value).filter(v => v.trim() !== '');
                }
            });

            return data;
        }

        // ==================== ПРЕДПРОСМОТР ====================
        function setupAutoPreview() {
            const form = document.getElementById('dynamic-form');
            if (form) {
                form.addEventListener('input', updatePreviewDelayed);
            }
        }

        function updatePreviewDelayed() {
            clearTimeout(previewTimeout);
            previewTimeout = setTimeout(updatePreview, 1000);
        }

        async function updatePreview() {
    if (!selectedTemplate) return;

    const loading = document.getElementById('preview-loading');
    const previewFrame = document.getElementById('preview-frame');

    loading.style.display = 'flex';

    const formData = collectFormData();
    const projectName = document.getElementById('projectName').value || 'Без названия';

    console.log('Отправка запроса предпросмотра:', {
        template_id: selectedTemplate,
        template_type: currentType,
        data: formData,
        project_name: projectName
    });

    try {
        const response = await fetch('preview.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                template_id: selectedTemplate,
                template_type: currentType,
                data: formData,
                project_name: projectName
            })
        });

        console.log('Статус ответа:', response.status);
        
        if (!response.ok) {
            throw new Error('HTTP error: ' + response.status);
        }

        const html = await response.text();
        console.log('Длина HTML:', html.length);
        console.log('Первые 200 символов:', html.substring(0, 200));

        // Проверяем, не ошибка ли это
        if (html.includes('Ошибка') || html.includes('error')) {
            console.error('Сервер вернул ошибку:', html);
            loading.style.display = 'none';
            previewFrame.srcdoc = html;
            return;
        }

        // Используем srcdoc вместо Blob (надёжнее)
        previewFrame.srcdoc = html;
        
        previewFrame.onload = () => {
            loading.style.display = 'none';
        };
        
        // Фолбэк: скрываем загрузку через 3 секунды в любом случае
        setTimeout(() => {
            loading.style.display = 'none';
        }, 3000);
        
    } catch (error) {
        console.error('Ошибка предпросмотра:', error);
        loading.style.display = 'none';
        previewFrame.srcdoc = `<div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #f72585; font-family: Arial;">
            <div style="text-align: center;">
                <p><strong>Ошибка загрузки предпросмотра</strong></p>
                <p style="font-size: 14px; color: #666;">${error.message}</p>
                <p style="font-size: 12px; color: #999;">Проверьте консоль браузера (F12)</p>
            </div>
        </div>`;
    }
}
        function setPreviewSize(size) {
            const iframe = document.getElementById('preview-frame');
            iframe.classList.remove('mobile', 'tablet', 'desktop');
            if (size !== 'desktop') iframe.classList.add(size);
        }

        // ==================== СОХРАНЕНИЕ ПРОЕКТА ====================
       async function saveProject() {
    console.log('saveProject вызван');
    
    const projectName = document.getElementById('projectName').value;
    console.log('Название проекта:', projectName);

    if (!projectName) {
        showNotification('Введите название проекта', 'error');
        return;
    }

    if (!selectedTemplate) {
        showNotification('Выберите шаблон', 'error');
        return;
    }

    const data = collectFormData();
    console.log('Собранные данные:', data);
    
    const editId = document.getElementById('edit-id').value;
    const privacy = document.querySelector('input[name="privacy"]:checked');
    const privacyValue = privacy ? privacy.value : '1';
    
    const requestData = {
        action: editId ? 'update' : 'create',
        id: editId,
        project_name: projectName,
        template_id: selectedTemplate,
        template_type: currentType,
        data: data,
        is_public: privacyValue
    };
    
    console.log('Отправляемые данные:', requestData);

    try {
        const response = await fetch('save_project.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(requestData)
        });
        
        console.log('Ответ получен, статус:', response.status);
        
        // Получаем текст ответа
        const responseText = await response.text();
        console.log('Текст ответа:', responseText);
        
        // Пробуем распарсить JSON
        try {
            const result = JSON.parse(responseText);
            console.log('Распарсенный результат:', result);
            
            if (result.success) {
                showNotification('Проект успешно сохранен!', 'success');
                setTimeout(() => {
                    window.location.href = 'profile.php?action=projects';
                }, 1500);
            } else {
                showNotification('Ошибка: ' + result.error, 'error');
            }
        } catch (e) {
            console.error('Ошибка парсинга JSON:', e);
            showNotification('Ошибка сервера: ' + responseText, 'error');
        }
        
    } catch (error) {
        console.error('Ошибка при сохранении:', error);
        showNotification('Ошибка при сохранении: ' + error.message, 'error');
    }
}
        // ==================== УВЕДОМЛЕНИЯ ====================
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }

        // ==================== ИНИЦИАЛИЗАЦИЯ ====================
        <?php if ($editProject): ?>
            window.onload = function() {
                setTimeout(() => {
                    generateForm('<?php echo $editProject['template_id']; ?>');
                    document.getElementById('preview-section').style.display = 'block';
                    setTimeout(updatePreview, 500);
                }, 100);
            };
        <?php endif; ?>
    </script>
</body>

</html>
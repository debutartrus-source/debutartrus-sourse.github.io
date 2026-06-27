<?php
require_once 'includes/config.php';

// Проверка авторизации
if (!$user->isAuthenticated()) {
    header('Location: login.php');
    exit;
}

$currentUser = $user->getCurrentUser();
$userStats = $user->getStats();
$userProjects = $user->getUserProjects(null, 20);
$favoriteTemplates = $user->getFavoriteTemplates();

$action = $_GET['action'] ?? 'dashboard';
$message = $_GET['message'] ?? '';

// Обработка POST запросов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_project'])) {
        if ($user->deleteProject($_POST['project_id'])) {
            header('Location: profile.php?action=projects&message=Проект удален');
            exit;
        }
    }

    if (isset($_POST['update_profile'])) {
        $user->updateProfile($currentUser['id'], $_POST);
        header('Location: profile.php?action=profile&message=Профиль обновлен');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - CVortex</title>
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
            position: relative;
        }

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

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-link {
            color: var(--light);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: var(--radius-full);
            transition: all 0.3s;
        }

        .nav-link:hover {
            background: rgba(139, 92, 246, 0.1);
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

        .btn-primary {
            background: var(--gradient-1);
            color: white;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
        }

        .btn-outline {
            border: 1px solid rgba(139, 92, 246, 0.5);
            color: var(--light);
            background: transparent;
        }

        .btn-outline:hover {
            background: rgba(139, 92, 246, 0.1);
        }

        /* Профиль */
        .profile-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
            align-items: start;
        }

        /* Сайдбар */
        .sidebar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-xl);
            padding: 30px;
        }

        .user-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .avatar {
            width: 100px;
            height: 100px;
            background: var(--gradient-1);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            animation: morph 8s ease-in-out infinite;
        }

        @keyframes morph {
            0%, 100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            33% { border-radius: 70% 30% 30% 70% / 70% 70% 30% 30%; }
            66% { border-radius: 50% 50% 50% 50% / 50% 50% 50% 50%; }
        }

        .user-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
            color: white;
        }

        .user-email {
            color: var(--gray);
            font-size: 14px;
        }

        .nav-menu {
            list-style: none;
            margin-top: 20px;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--gray);
            text-decoration: none;
            border-radius: var(--radius-md);
            transition: all 0.3s;
        }

        .nav-item a:hover,
        .nav-item a.active {
            background: rgba(139, 92, 246, 0.1);
            color: white;
        }

        .nav-item a i {
            width: 20px;
            color: var(--primary);
        }

        /* Основной контент */
        .main-content {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-xl);
            padding: 30px;
        }

        .page-title {
            font-size: 28px;
            font-family: 'Syne', sans-serif;
            margin-bottom: 30px;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Статистика */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-lg);
            padding: 25px;
            text-align: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .stat-icon {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--gray);
            font-size: 14px;
        }

        /* Сетка проектов */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .project-card {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.3);
        }

        .project-preview {
            height: 140px;
            background: linear-gradient(135deg, #0F172A, #1E293B);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-bottom: 1px solid rgba(139, 92, 246, 0.2);
        }

        .project-preview i {
            font-size: 48px;
            color: var(--primary);
            opacity: 0.8;
        }

        .project-type-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 4px 12px;
            background: var(--gradient-1);
            color: white;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .project-info {
            padding: 20px;
        }

        .project-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: white;
            line-height: 1.4;
        }

        .project-meta {
            display: flex;
            gap: 15px;
            color: var(--gray);
            font-size: 13px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .project-meta i {
            color: var(--primary);
            margin-right: 4px;
        }

        .project-privacy {
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .project-privacy.public {
            background: rgba(16, 185, 129, 0.15);
            color: #10B981;
        }

        .project-privacy.private {
            background: rgba(236, 72, 153, 0.15);
            color: #EC4899;
        }

        .project-actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 13px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.3s;
        }

        .btn-primary.btn-sm {
            background: var(--gradient-1);
            color: white;
            border: none;
        }

        .btn-outline.btn-sm {
            background: transparent;
            border: 1px solid rgba(139, 92, 246, 0.5);
            color: var(--gray);
        }

        .btn-outline.btn-sm:hover {
            border-color: var(--primary);
            color: white;
            background: rgba(139, 92, 246, 0.1);
        }

        /* Пустое состояние */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: rgba(15, 23, 42, 0.8);
            border-radius: var(--radius-lg);
            color: var(--gray);
        }

        .empty-state i {
            font-size: 48px;
            color: rgba(139, 92, 246, 0.3);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: white;
            margin-bottom: 10px;
        }

        /* Уведомления */
        .alert {
            padding: 16px 20px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid #10B981;
            border-radius: var(--radius-md);
            color: #10B981;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Формы */
        .form-container {
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 20px;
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

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* Модальное окно */
        .share-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .share-modal.active {
            display: flex;
        }

        .share-content {
            background: #1E293B;
            border-radius: 24px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            border: 1px solid rgba(139, 92, 246, 0.3);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
        }

        .share-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .share-header h3 {
            color: white;
            font-size: 22px;
        }

        .close-btn {
            background: none;
            border: none;
            color: var(--gray);
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: white;
        }

        .share-url {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .share-url input {
            flex: 1;
            padding: 12px 16px;
            background: #0F172A;
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 12px;
            color: white;
            font-size: 14px;
        }

        .share-url input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .copy-btn {
            padding: 12px 24px;
            background: var(--gradient-1);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.3s;
        }

        .copy-btn:hover {
            transform: scale(1.05);
        }

        .share-social {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .social-btn:hover {
            transform: translateY(-5px);
        }

        .social-btn.telegram {
            background: #0088cc;
        }

        .social-btn.vk {
            background: #4a76a8;
        }

        

        /* Уведомление */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            background: #1E293B;
            border-left: 4px solid var(--primary);
            border-radius: 12px;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
            z-index: 1100;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .notification.success {
            border-left-color: #10B981;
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
            .profile-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .sidebar {
                width: 100%;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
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
            <div class="nav-links">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-home"></i> Главная
                </a>
                <a href="constructor.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Новый проект
                </a>
            </div>
        </div>

        <div class="profile-container">
            <!-- Сайдбар -->
            <div class="sidebar">
                <div class="user-info">
                    <div class="avatar">
                        <?php echo strtoupper(substr($currentUser['username'] ?? 'U', 0, 1)); ?>
                    </div>
                    <div class="user-name"><?php echo htmlspecialchars($currentUser['full_name'] ?? $currentUser['username'] ?? 'Пользователь'); ?></div>
                    <div class="user-email"><?php echo htmlspecialchars($currentUser['email'] ?? ''); ?></div>
                </div>

                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="?action=dashboard" class="<?php echo $action == 'dashboard' ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt"></i>
                            Дашборд
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?action=projects" class="<?php echo $action == 'projects' ? 'active' : ''; ?>">
                            <i class="fas fa-folder"></i>
                            Мои проекты
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?action=favorites" class="<?php echo $action == 'favorites' ? 'active' : ''; ?>">
                            <i class="fas fa-star"></i>
                            Избранное
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?action=profile" class="<?php echo $action == 'profile' ? 'active' : ''; ?>">
                            <i class="fas fa-user"></i>
                            Профиль
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?action=settings" class="<?php echo $action == 'settings' ? 'active' : ''; ?>">
                            <i class="fas fa-cog"></i>
                            Настройки
                        </a>
                    </li>
                    <li class="nav-item" style="margin-top: 30px;">
                        <a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            Выйти
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Основной контент -->
            <div class="main-content">
                <?php if ($message): ?>
                    <div class="alert">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($action == 'dashboard'): ?>
                    <h1 class="page-title">Дашборд</h1>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                            <div class="stat-value"><?php echo $userStats['total_projects'] ?? 0; ?></div>
                            <div class="stat-label">Проектов</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-eye"></i></div>
                            <div class="stat-value"><?php echo $userStats['total_views'] ?? 0; ?></div>
                            <div class="stat-label">Просмотров</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-download"></i></div>
                            <div class="stat-value"><?php echo $userStats['total_downloads'] ?? 0; ?></div>
                            <div class="stat-label">Скачиваний</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-star"></i></div>
                            <div class="stat-value"><?php echo $userStats['favorite_templates'] ?? 0; ?></div>
                            <div class="stat-label">Избранных шаблонов</div>
                        </div>
                    </div>

                    <h2 style="margin: 30px 0 20px; color: white;">Последние проекты</h2>

                    <!-- Проекты в дашборде -->
                    <?php if (empty($userProjects)): ?>
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <h3>У вас пока нет проектов</h3>
                            <p>Создайте свой первый проект в конструкторе</p>
                            <a href="constructor.php" class="btn btn-primary" style="margin-top: 20px;">
                                <i class="fas fa-plus-circle"></i> Создать проект
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="projects-grid">
                            <?php foreach ($userProjects as $project): ?>
                                <div class="project-card">
                                    <div class="project-preview">
                                        <?php
                                        // Определяем иконку в зависимости от типа
                                        $iconClass = 'fa-id-card';
                                        $iconText = 'Визитка';

                                        if (isset($project['type']) && $project['type'] == 'resume') {
                                            $iconClass = 'fa-file-alt';
                                            $iconText = 'Резюме';
                                        } elseif (isset($project['template_id']) && $project['template_id'] > 6) {
                                            $iconClass = 'fa-file-alt';
                                            $iconText = 'Резюме';
                                        }
                                        ?>
                                        <i class="fas <?php echo $iconClass; ?>"></i>
                                        <span class="project-type-badge"><?php echo $iconText; ?></span>
                                    </div>
                                    <div class="project-info">
                                        <h3 class="project-name"><?php echo htmlspecialchars($project['project_name']); ?></h3>
                                        <div class="project-meta">
                                            <span><i class="fas fa-eye"></i> <?php echo intval($project['views']); ?></span>
                                            <span><i class="fas fa-calendar"></i> <?php echo date('d.m.Y', strtotime($project['created_at'])); ?></span>
                                            <span class="project-privacy <?php echo $project['is_public'] ? 'public' : 'private'; ?>">
                                                <i class="fas fa-<?php echo $project['is_public'] ? 'globe' : 'lock'; ?>"></i>
                                                <?php echo $project['is_public'] ? 'Публичный' : 'Приватный'; ?>
                                            </span>
                                        </div>
                                        <div class="project-actions">
                                            <a href="view.php?slug=<?php echo $project['project_slug']; ?>" class="btn btn-primary btn-sm" target="_blank">
                                                <i class="fas fa-eye"></i> Просмотр
                                            </a>
                                            <a href="constructor.php?edit=<?php echo $project['id']; ?>" class="btn btn-outline btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($project['is_public']): ?>
                                                <button class="btn btn-outline btn-sm share-btn" onclick="shareProject('<?php echo $project['project_slug']; ?>', '<?php echo htmlspecialchars($project['project_name']); ?>')">
                                                    <i class="fas fa-share-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить проект? Это действие нельзя отменить.');">
                                                <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                                <button type="submit" name="delete_project" class="btn btn-outline btn-sm" style="border-color: #EC4899; color: #EC4899;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php elseif ($action == 'projects'): ?>
                    <h1 class="page-title">Мои проекты</h1>

                    <?php if (empty($userProjects)): ?>
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <h3>У вас пока нет проектов</h3>
                            <p>Создайте свой первый проект в конструкторе</p>
                            <a href="constructor.php" class="btn btn-primary" style="margin-top: 20px;">
                                <i class="fas fa-plus-circle"></i> Создать проект
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="projects-grid">
                            <?php foreach ($userProjects as $project): ?>
                                <div class="project-card">
                                    <div class="project-preview">
                                        <?php
                                        $iconClass = 'fa-id-card';
                                        $iconText = 'Визитка';

                                        if (isset($project['type']) && $project['type'] == 'resume') {
                                            $iconClass = 'fa-file-alt';
                                            $iconText = 'Резюме';
                                        } elseif (isset($project['template_id']) && $project['template_id'] > 6) {
                                            $iconClass = 'fa-file-alt';
                                            $iconText = 'Резюме';
                                        }
                                        ?>
                                        <i class="fas <?php echo $iconClass; ?>"></i>
                                        <span class="project-type-badge"><?php echo $iconText; ?></span>
                                    </div>
                                    <div class="project-info">
                                        <h3 class="project-name"><?php echo htmlspecialchars($project['project_name']); ?></h3>
                                        <div class="project-meta">
                                            <span><i class="fas fa-eye"></i> <?php echo intval($project['views']); ?></span>
                                            <span><i class="fas fa-calendar"></i> <?php echo date('d.m.Y', strtotime($project['created_at'])); ?></span>
                                            <span class="project-privacy <?php echo $project['is_public'] ? 'public' : 'private'; ?>">
                                                <i class="fas fa-<?php echo $project['is_public'] ? 'globe' : 'lock'; ?>"></i>
                                                <?php echo $project['is_public'] ? 'Публичный' : 'Приватный'; ?>
                                            </span>
                                        </div>
                                        <div class="project-actions">
                                            <a href="view.php?slug=<?php echo $project['project_slug']; ?>" class="btn btn-primary btn-sm" target="_blank">
                                                <i class="fas fa-eye"></i> Просмотр
                                            </a>
                                            <a href="constructor.php?edit=<?php echo $project['id']; ?>" class="btn btn-outline btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($project['is_public']): ?>
                                                <button class="btn btn-outline btn-sm share-btn" onclick="shareProject('<?php echo $project['project_slug']; ?>', '<?php echo htmlspecialchars($project['project_name']); ?>')">
                                                    <i class="fas fa-share-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить проект? Это действие нельзя отменить.');">
                                                <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                                <button type="submit" name="delete_project" class="btn btn-outline btn-sm" style="border-color: #EC4899; color: #EC4899;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php elseif ($action == 'profile'): ?>
                    <h1 class="page-title">Редактирование профиля</h1>

                    <div class="form-container">
                        <form method="POST">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user"></i>
                                    Имя пользователя
                                </label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['username'] ?? ''); ?>" disabled>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email
                                </label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($currentUser['email'] ?? ''); ?>" disabled>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user-tag"></i>
                                    Полное имя
                                </label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($currentUser['full_name'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-briefcase"></i>
                                    Профессия
                                </label>
                                <input type="text" name="profession" class="form-control" value="<?php echo htmlspecialchars($currentUser['profession'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-building"></i>
                                    Компания
                                </label>
                                <input type="text" name="company" class="form-control" value="<?php echo htmlspecialchars($currentUser['company'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-globe"></i>
                                    Сайт
                                </label>
                                <input type="url" name="website" class="form-control" value="<?php echo htmlspecialchars($currentUser['website'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Телефон
                                </label>
                                <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-align-left"></i>
                                    О себе
                                </label>
                                <textarea name="bio" class="form-control" rows="4"><?php echo htmlspecialchars($currentUser['bio'] ?? ''); ?></textarea>
                            </div>

                            <button type="submit" name="update_profile" class="btn btn-primary">
                                <i class="fas fa-save"></i> Сохранить
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Функция для открытия модального окна с ссылкой
        function shareProject(slug, name) {
            const url = window.location.origin + '/view.php?slug=' + slug;
            const modal = document.createElement('div');
            modal.className = 'share-modal active';
            modal.id = 'shareModal';

            modal.innerHTML = `
                <div class="share-content">
                    <div class="share-header">
                        <h3>Поделиться проектом</h3>
                        <button class="close-btn" onclick="closeShareModal()">&times;</button>
                    </div>
                    <p style="color: var(--gray); margin-bottom: 15px;">Проект: ${name}</p>
                    <div class="share-url">
                        <input type="text" id="shareUrl" value="${url}" readonly>
                        <button class="copy-btn" onclick="copyShareUrl()">Копировать</button>
                    </div>
                    <div class="share-social">
                        <button class="social-btn telegram" onclick="shareSocial('telegram', '${url}', '${name}')">
                            <i class="fab fa-telegram"></i>
                        </button>
                        <button class="social-btn vk" onclick="shareSocial('vk', '${url}', '${name}')">
                            <i class="fab fa-vk"></i>
                        </button>
                        
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
        }

        // Закрытие модального окна
        function closeShareModal() {
            const modal = document.getElementById('shareModal');
            if (modal) {
                modal.remove();
            }
        }

        // Копирование ссылки
        function copyShareUrl() {
            const urlInput = document.getElementById('shareUrl');
            urlInput.select();
            urlInput.setSelectionRange(0, 99999);
            document.execCommand('copy');
            showNotification('Ссылка скопирована!');
        }

        // Поделиться в соцсетях
        function shareSocial(platform, url, title) {
            let shareUrl = '';
            switch (platform) {
                case 'telegram':
                    shareUrl = `https://t.me/share/url?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`;
                    break;
                case 'vk':
                    shareUrl = `https://vk.com/share.php?url=${encodeURIComponent(url)}&title=${encodeURIComponent(title)}`;
                    break;
            }
            window.open(shareUrl, '_blank', 'width=600,height=400');
        }

        // Показать уведомление
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(notification);
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Закрытие по клику вне модального окна
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('shareModal');
            if (modal && e.target === modal) {
                closeShareModal();
            }
        });

        // Закрытие по Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeShareModal();
            }
        });
    </script>
</body>
</html>
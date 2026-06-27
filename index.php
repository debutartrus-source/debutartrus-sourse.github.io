git fetch origin
git checkout 1-первый-проект-сайт-конструктор-резюме-и-визиток
<?php
require_once 'includes/config.php';
// Мета-теги для SEO
$pageTitle = "CVortex — конструктор визиток и резюме онлайн";
$pageDescription = "Создайте профессиональную визитку или резюме онлайн бесплатно. 20+ современных шаблонов, легкая настройка, экспорт в PDF и HTML. Конструктор визиток для бизнеса и частных лиц.";
$pageKeywords = "конструктор визиток, создать визитку онлайн, сделать визитку, дизайн визиток, резюме онлайн, шаблоны визиток, визитки конструктор, cvortex, конструктор резюме, резюме онлайн";
// Получаем реальное количество пользователей
$usersCount = $db->fetchOne("SELECT COUNT(*) as count FROM users")['count'] ?? 0;

// Получаем реальное количество проектов
$projectsCount = $db->fetchOne("SELECT COUNT(*) as count FROM projects")['count'] ?? 0;

// Получаем все шаблоны
$allTemplates = $db->fetchAll(
    "SELECT * FROM templates WHERE is_active = 1 ORDER BY type, popularity DESC"
);

// Разделяем на визитки и резюме
$businessCards = array_filter($allTemplates, function ($t) {
    return $t['type'] == 'business-card';
});

$resumes = array_filter($allTemplates, function ($t) {
    return $t['type'] == 'resume';
});
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
<meta name="description" content="<?php echo $pageDescription; ?>">
<meta name="keywords" content="конструктор визиток, создать визитку онлайн, сделать визитку, дизайн визиток, резюме онлайн, шаблоны визиток, визитки конструктор, cvortex, конструктор резюме, резюме онлайн">

    <!-- Open Graph для соцсетей и поисковиков -->
<meta property="og:title" content="CVortex — конструктор визиток и резюме">
<meta property="og:description" content="Создайте профессиональную визитку или резюме онлайн бесплатно. 20+ шаблонов, экспорт в PDF, личный кабинет.">
<meta property="og:image" content="https://cvortex.ru/assets/images/og-preview.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="https://cvortex.ru">
<meta property="og:type" content="website">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="/assets/images/favicon/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon/favicon.svg" />
<link rel="shortcut icon" href="/assets/images/favicon/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon/apple-touch-icon.png" />
<link rel="manifest" href="/assets/images/favicon/site.webmanifest" />

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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
            --gradient-3: linear-gradient(225deg, #8B5CF6, #06B6D4);
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-2xl: 32px;
            --radius-full: 9999px;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--darker);
            color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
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
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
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
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            position: relative;
            z-index: 1;
        }

        /* Шапка */
        .header {
            padding: 30px 0;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-full);
            padding: 16px 32px;
            box-shadow: var(--shadow-lg);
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
            gap: 30px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
            padding: 8px 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-1);
            transition: width 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn {
            padding: 12px 28px;
            border-radius: var(--radius-full);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary {
            background: var(--gradient-1);
            color: white;
            box-shadow: var(--shadow-lg);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(139, 92, 246, 0.5);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
        }

        .btn-outline:hover {
            border-color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-lg {
            padding: 16px 36px;
            font-size: 18px;
        }

        /* Hero секция */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            min-height: 80vh;
            padding: 50px 0;
        }

        .hero-content {
            position: relative;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(139, 92, 246, 0.2);
            border: 1px solid rgba(139, 92, 246, 0.5);
            border-radius: var(--radius-full);
            font-size: 14px;
            margin-bottom: 30px;
            color: var(--primary-light);
        }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: 64px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #fff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
        }

        .hero-title span {
            display: block;
            font-size: 54px;
            color: var(--secondary);
            -webkit-text-fill-color: var(--secondary);
        }

        .hero-description {
            font-size: 18px;
            color: var(--gray);
            margin-bottom: 40px;
            max-width: 500px;
            line-height: 1.8;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-bottom: 40px;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }

        .stat-label {
            font-size: 14px;
            color: var(--gray);
        }

        .hero-actions {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero-image {
            position: relative;
        }

        .image-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 100%;
            background: var(--gradient-2);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation: morph 8s ease-in-out infinite;
            overflow: hidden;
            box-shadow: var(--shadow-2xl);
        }

        @keyframes morph {
            0%, 100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            33% { border-radius: 70% 30% 30% 70% / 70% 70% 30% 30%; }
            66% { border-radius: 50% 50% 50% 50% / 50% 50% 50% 50%; }
        }

        .image-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            mix-blend-mode: overlay;
            opacity: 0.8;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .float-el {
            position: absolute;
            width: 60px;
            height: 60px;
            background: var(--gradient-1);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation: float 6s ease-in-out infinite;
        }

        .float-el-1 {
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            background: var(--gradient-3);
            opacity: 0.5;
        }

        .float-el-2 {
            bottom: -20px;
            left: -20px;
            width: 80px;
            height: 80px;
            background: var(--gradient-1);
            animation-delay: -2s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(20px, -20px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        /* Секция возможностей */
        .features-section {
            padding: 100px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-tag {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(139, 92, 246, 0.2);
            border: 1px solid rgba(139, 92, 246, 0.5);
            border-radius: var(--radius-full);
            font-size: 14px;
            margin-bottom: 20px;
            color: var(--primary-light);
        }

        .section-header h2 {
            font-family: 'Syne', sans-serif;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #fff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-header p {
            font-size: 18px;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-xl);
            padding: 40px 30px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: var(--gradient-1);
            border-radius: var(--radius-xl);
            opacity: 0;
            transition: opacity 0.3s;
            z-index: -1;
        }

        .feature-card:hover::before {
            opacity: 0.3;
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient-1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: white;
            margin-bottom: 25px;
            transform: rotate(10deg);
            transition: transform 0.3s;
        }

        .feature-card:hover .feature-icon {
            transform: rotate(0deg) scale(1.1);
        }

        .feature-card h3 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 15px;
            color: white;
        }

        .feature-card p {
            color: var(--gray);
            line-height: 1.7;
        }

        /* Секции шаблонов */
        .templates-section {
            padding: 60px 0;
        }

        .templates-section-title {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
        }

        .templates-section-title i {
            color: var(--primary);
            font-size: 32px;
        }

        .templates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .template-card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-xl);
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .template-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 20px 30px rgba(139, 92, 246, 0.3);
        }

        .template-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .template-preview {
            height: 200px;
            overflow: hidden;
            position: relative;
            background: var(--gradient-2);
        }

        /* Исправленные стили для превью */
.template-preview {
    height: 200px;
    overflow: hidden;
    position: relative;
    background: var(--gradient-2);
    border-radius: var(--radius-xl) var(--radius-xl) 0 0;
}

/* Стили для картинок */
.preview-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    transition: transform 0.3s ease;
}

.template-card:hover .preview-img {
    transform: scale(1.05);
}

/* ИСПРАВЛЕННЫЕ стили для iframe превью */
.preview-iframe {
    width: 100%;
    height: 100%;
    border: none;
    background: white;
    pointer-events: none;
    /* Убираем проблемный scale */
    transform: scale(0.5);
    transform-origin: top left;
    /* Компенсируем scale, увеличивая размеры */
    width: 200%;
    height: 200%;
}

/* Стили для заглушки */
.preview-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--gray);
    font-size: 48px;
    background: linear-gradient(135deg, #0F172A, #1E293B);
}

.preview-placeholder i {
    opacity: 0.5;
    margin-bottom: 10px;
}

.preview-placeholder span {
    font-size: 14px;
    color: #94A3B8;
}
        .template-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 12px;
            background: linear-gradient(135deg, #FBBF24, #F59E0B);
            color: #0F172A;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .template-info {
            padding: 20px;
        }

        .template-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
            color: white;
        }

        .template-description {
            font-size: 13px;
            color: var(--gray);
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .template-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }

        .template-category {
            background: rgba(139, 92, 246, 0.15);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 50px;
        }

        .template-uses {
            color: var(--gray);
        }

        .template-uses i {
            color: var(--primary);
            margin-right: 3px;
            font-size: 11px;
        }

        /* Призыв к действию */
        .cta-section {
            padding: 80px 0;
            text-align: center;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 60px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-2xl);
            position: relative;
            overflow: hidden;
        }

        .cta-content::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .cta-content h2 {
            font-family: 'Syne', sans-serif;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
            position: relative;
        }

        .cta-content p {
            font-size: 18px;
            color: var(--gray);
            margin-bottom: 40px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            position: relative;
            flex-wrap: wrap;
        }

        /* Футер */
        .footer {
            margin-top: 100px;
            padding: 60px 0 30px;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-logo {
            font-family: 'Syne', sans-serif;
            font-size: 24px;
            font-weight: 700;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .footer-description {
            color: var(--gray);
            max-width: 300px;
            font-size: 14px;
            line-height: 1.7;
        }

        .footer-title {
            font-size: 16px;
            font-weight: 600;
            color: white;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .footer-contact {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-contact i {
            color: var(--primary);
            width: 20px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            color: var(--gray);
            font-size: 20px;
            transition: color 0.3s;
        }

        .social-link:hover {
            color: var(--primary);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(139, 92, 246, 0.1);
            color: var(--gray);
            font-size: 13px;
        }

        /* Адаптивность */
        @media (max-width: 1024px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 40px;
            }
            .hero-description { margin: 0 auto; }
            .hero-stats { justify-content: center; }
            .hero-actions { justify-content: center; }
        }

        @media (max-width: 768px) {
            .container { padding: 0 15px; }
            .header { flex-direction: column; gap: 15px; border-radius: 20px; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 10px; }
            .btn { padding: 8px 16px; font-size: 13px; }
            .hero-title { font-size: 42px; }
            .hero-title span { font-size: 36px; }
            .section-header h2 { font-size: 36px; }
            .templates-section-title { font-size: 28px; }
            .templates-grid { grid-template-columns: 1fr; gap: 20px; }
            .template-preview { height: 180px; }
            .cta-content { padding: 40px 20px; }
            .cta-buttons { flex-direction: column; }
            .footer-grid { grid-template-columns: 1fr; text-align: center; }
            .footer-description { margin: 0 auto; }
            .footer-contact { justify-content: center; }
            .social-links { justify-content: center; }
        }

        @media (max-width: 480px) {
            .hero-title { font-size: 36px; }
            .hero-title span { font-size: 30px; }
            .section-header h2 { font-size: 28px; }
            .template-preview { height: 160px; }
        }
        /* Стили для превью-картинок */
.preview-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    transition: transform 0.3s ease;
}

.template-card:hover .preview-img {
    transform: scale(1.05);
}

.preview-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--gray);
    font-size: 48px;
    background: linear-gradient(135deg, #0F172A, #1E293B);
}

.preview-placeholder i {
    opacity: 0.5;
    margin-bottom: 10px;
}

.preview-placeholder span {
    font-size: 14px;
    color: #94A3B8;
}
/* Стили для превью-картинок */
.preview-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    transition: transform 0.3s ease;
}

.template-card:hover .preview-img {
    transform: scale(1.05);
}

/* Стили для iframe превью */
.preview-iframe {
    width: 100%;
    height: 100%;
    border: none;
    background: white;
    pointer-events: none;
    transform: scale(0.7);
    transform-origin: 0 0;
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

    <!-- HEADER -->
    <header class="header">
        <div class="container">
            <nav class="nav" data-aos="fade-down">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <span class="logo-text">CVortex</span>
                </div>

                <div class="nav-links">
                    <a href="./blog/" class="nav-link">Блог</a>
                    <a href="#features" class="nav-link">Возможности</a>
                    <a href="#business-cards" class="nav-link">Визитки</a>
                    <a href="#resumes" class="nav-link">Резюме</a>
                    <?php if ($user->isAuthenticated()): ?>
                        <a href="constructor.php" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i>
                            Создать
                        </a>
                        <a href="profile.php" class="btn btn-glass">
                            <i class="fas fa-user"></i>
                            Профиль
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-glass">Войти</a>
                        <a href="register.php" class="btn btn-primary">Регистрация</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div class="hero-content" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="fas fa-bolt"></i>
                    Бесплатный конструктор
                </div>
                <h1 class="hero-title">
                    Создай вихрь
                    <span>в своей карьере</span>
                </h1>
                <p class="hero-description">
                    CVortex — это современный конструктор резюме и визиток.
                    Выбирайте из более чем 20 эксклюзивных шаблонов, настраивайте под себя
                    и получайте готовый результат за минуты.
                </p>

                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">20+</div>
                        <div class="stat-label">Шаблонов</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $usersCount; ?></div>
                        <div class="stat-label">Пользователей</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $projectsCount; ?></div>
                        <div class="stat-label">Проектов</div>
                    </div>
                </div>

                <div class="hero-actions">
                    <?php if ($user->isAuthenticated()): ?>
                        <a href="constructor.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-magic"></i>
                            Создать проект
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i>
                            Начать бесплатно
                        </a>
                    <?php endif; ?>
                    <a href="#business-cards" class="btn btn-outline btn-lg">
                        <i class="fas fa-eye"></i>
                        Смотреть шаблоны
                    </a>
                </div>
            </div>

            <div class="hero-image" data-aos="fade-left">
                <div class="image-wrapper">
                    <img src="https://images.unsplash.com/photo-1586281380117-5a60ae2050cc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="CVortex Preview">
                </div>
                <div class="floating-elements">
                    <div class="float-el float-el-1"></div>
                    <div class="float-el float-el-2"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-tag">✦ ВОЗМОЖНОСТИ</div>
                <h2>Почему выбирают CVortex</h2>
                <p>Все необходимое для создания профессионального имиджа</p>
            </div>

            <div class="features-grid">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Мгновенная генерация</h3>
                    <p>Создайте готовую страницу за минуту. Просто заполните форму и нажмите кнопку.</p>
                </div>

                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3>Эксклюзивные шаблоны</h3>
                    <p>20+ уникальных дизайнов для разных профессий и стилей. Регулярно добавляем новые.</p>
                </div>

                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <h3>Экспорт в PDF</h3>
                    <p>Скачивайте готовое резюме в PDF одним кликом. Идеально для отправки работодателю.</p>
                </div>

                <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                    <h3>Хранение в облаке</h3>
                    <p>Все проекты сохраняются в личном кабинете. Доступны с любого устройства.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BUSINESS CARDS SECTION -->
<section id="business-cards" class="templates-section">
    <div class="container">
        <div class="templates-section-title" data-aos="fade-right">
            <i class="fas fa-id-card"></i>
            Визитки
        </div>
        <div class="templates-grid">
            <?php
            foreach ($businessCards as $template):
                // Сначала проверяем JPG
                $previewJpg = '/uploads/previews/' . $template['template_id'] . '.jpg';
                $fullJpgPath = $_SERVER['DOCUMENT_ROOT'] . $previewJpg;
                
                // Если JPG нет, проверяем PNG
                $previewPng = '/uploads/previews/' . $template['template_id'] . '.png';
                $fullPngPath = $_SERVER['DOCUMENT_ROOT'] . $previewPng;
                
                // Если нет картинки, используем HTML
                $previewHtml = '/uploads/previews/' . $template['template_id'] . '.html';
                $fullHtmlPath = $_SERVER['DOCUMENT_ROOT'] . $previewHtml;
                
                $hasJpg = file_exists($fullJpgPath);
                $hasPng = file_exists($fullPngPath);
                $hasHtml = file_exists($fullHtmlPath);
            ?>
                <div class="template-card" data-aos="fade-up">
                    <a href="<?php echo $user->isAuthenticated() ? 'constructor.php?template=' . $template['template_id'] : 'register.php'; ?>" class="template-link">
                        <div class="template-preview">
                            <?php if ($hasJpg): ?>
                                <img src="<?php echo $previewJpg; ?>" 
                                     alt="<?php echo htmlspecialchars($template['name']); ?>"
                                     class="preview-img">
                            <?php elseif ($hasPng): ?>
                                <img src="<?php echo $previewPng; ?>" 
                                     alt="<?php echo htmlspecialchars($template['name']); ?>"
                                     class="preview-img">
                            <?php elseif ($hasHtml): ?>
                                <iframe src="<?php echo $previewHtml; ?>"
                                        class="preview-iframe"
                                        loading="lazy"
                                        sandbox="allow-same-origin"></iframe>
                            <?php else: ?>
                                <div class="preview-placeholder">
                                    <i class="fas fa-id-card"></i>
                                    <span><?php echo htmlspecialchars($template['name']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($template['is_premium']): ?>
                                <span class="template-badge">PREMIUM</span>
                            <?php endif; ?>
                        </div>
                        <div class="template-info">
                            <h3 class="template-name"><?php echo htmlspecialchars($template['name']); ?></h3>
                            <div class="template-description"><?php echo htmlspecialchars($template['description'] ?? ''); ?></div>
                            <div class="template-meta">
                                <span class="template-category">
                                    <?php
                                    $categories = [
                                        'classic' => 'Классическая',
                                        'professional' => 'Профессиональная',
                                        'creative' => 'Креативная',
                                        'minimal' => 'Минимализм',
                                        'corporate' => 'Корпоративная',
                                        'tech' => 'IT'
                                    ];
                                    echo $categories[$template['category']] ?? $template['category'] ?? 'Стандартная';
                                    ?>
                                </span>
                             <span class="template-uses">
    <i class="fas fa-eye"></i> 
    <?php 
    $usageCount = 0;
    $result = $db->fetchOne(
        "SELECT COUNT(*) as count FROM projects p 
         JOIN templates t ON p.template_id = t.id 
         WHERE t.template_id = ?",
        [$template['template_id']]
    );
    if ($result && isset($result['count'])) {
        $usageCount = (int)$result['count'];
    }
    echo $usageCount;
    ?>
</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

    <!-- RESUMES SECTION -->
<section id="resumes" class="templates-section">
    <div class="container">
        <div class="templates-section-title" data-aos="fade-right">
            <i class="fas fa-file-alt"></i>
            Резюме
        </div>
        <div class="templates-grid">
            <?php
            foreach ($resumes as $template):
                // Сначала проверяем JPG
                $previewJpg = '/uploads/previews/' . $template['template_id'] . '.jpg';
                $fullJpgPath = $_SERVER['DOCUMENT_ROOT'] . $previewJpg;
                
                // Если JPG нет, проверяем PNG
                $previewPng = '/uploads/previews/' . $template['template_id'] . '.png';
                $fullPngPath = $_SERVER['DOCUMENT_ROOT'] . $previewPng;
                
                // Если нет картинки, используем HTML
                $previewHtml = '/uploads/previews/' . $template['template_id'] . '.html';
                $fullHtmlPath = $_SERVER['DOCUMENT_ROOT'] . $previewHtml;
                
                $hasJpg = file_exists($fullJpgPath);
                $hasPng = file_exists($fullPngPath);
                $hasHtml = file_exists($fullHtmlPath);
            ?>
                <div class="template-card" data-aos="fade-up">
                    <a href="<?php echo $user->isAuthenticated() ? 'constructor.php?template=' . $template['template_id'] : 'register.php'; ?>" class="template-link">
                        <div class="template-preview">
                            <?php if ($hasJpg): ?>
                                <img src="<?php echo $previewJpg; ?>" 
                                     alt="<?php echo htmlspecialchars($template['name']); ?>"
                                     class="preview-img">
                            <?php elseif ($hasPng): ?>
                                <img src="<?php echo $previewPng; ?>" 
                                     alt="<?php echo htmlspecialchars($template['name']); ?>"
                                     class="preview-img">
                            <?php elseif ($hasHtml): ?>
                                <iframe src="<?php echo $previewHtml; ?>"
                                        class="preview-iframe"
                                        loading="lazy"
                                        sandbox="allow-same-origin"></iframe>
                            <?php else: ?>
                                <div class="preview-placeholder">
                                    <i class="fas fa-file-alt"></i>
                                    <span><?php echo htmlspecialchars($template['name']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($template['is_premium']): ?>
                                <span class="template-badge">PREMIUM</span>
                            <?php endif; ?>
                        </div>
                        <div class="template-info">
                            <h3 class="template-name"><?php echo htmlspecialchars($template['name']); ?></h3>
                            <div class="template-description"><?php echo htmlspecialchars($template['description'] ?? ''); ?></div>
                            <div class="template-meta">
                                <span class="template-category">
                                    <?php
                                    $categories = [
                                        'minimal' => 'Минималистичное',
                                        'creative' => 'Креативное',
                                        'professional' => 'Профессиональное',
                                        'compact' => 'Компактное',
                                        'academic' => 'Академическое',
                                        'executive' => 'Executive'
                                    ];
                                    echo $categories[$template['category']] ?? $template['category'] ?? 'Стандартное';
                                    ?>
                                </span>
                               <span class="template-uses">
    <i class="fas fa-eye"></i> 
    <?php 
    $usageCount = 0;
    $result = $db->fetchOne(
        "SELECT COUNT(*) as count FROM projects p 
         JOIN templates t ON p.template_id = t.id 
         WHERE t.template_id = ?",
        [$template['template_id']]
    );
    if ($result && isset($result['count'])) {
        $usageCount = (int)$result['count'];
    }
    echo $usageCount;
    ?>
</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2>Готовы создать шедевр?</h2>
                <p>Присоединяйтесь к сообществу творческих людей, которые уже изменили свои карьеры с CVortex.</p>
                <div class="cta-buttons">
                    <?php if ($user->isAuthenticated()): ?>
                        <a href="constructor.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus-circle"></i>
                            Создать проект
                        </a>
                        <a href="profile.php" class="btn btn-outline btn-lg">
                            <i class="fas fa-folder"></i>
                            Мои работы
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i>
                            Начать бесплатно
                        </a>
                        <a href="login.php" class="btn btn-outline btn-lg">
                            <i class="fas fa-sign-in-alt"></i>
                            Войти
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">CVortex</div>
                    <p class="footer-description">
                        Современный конструктор резюме и визиток. Создавай профессионально, выделяйся среди других.
                    </p>
                </div>

                <div>
                    <h4 class="footer-title">Навигация</h4>
                    <ul class="footer-links">
                        <li><a href="#features">Возможности</a></li>
                        <li><a href="#business-cards">Визитки</a></li>
                        <li><a href="#resumes">Резюме</a></li>
                 
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Информация</h4>
                    <ul class="footer-links">
                        <li><a href="about.php">О нас</a></li>
                        <li><a href="terms.php">Пользовательское соглашение</a></li>
                        <li><a href="privacy.php">Политика конфиденциальности</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Контакты</h4>
                    <div class="footer-contact">
                        <i class="fas fa-envelope"></i>
                        <span>sapporttm@gmail.com</span>
                    </div>
                    <div class="footer-contact">
                        <i class="fas fa-clock"></i>
                        <span>Ответ в течение 24 часов</span>
                    </div>
                   
                </div>
            </div>

            <div class="footer-bottom">
                © <?php echo date('Y'); ?> CVortex. Все права защищены.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        // Плавная прокрутка к якорям
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>

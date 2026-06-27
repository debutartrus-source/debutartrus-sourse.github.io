<?php
require_once 'includes/config.php';

$slug = $_GET['slug'] ?? '';

if (!$slug) {
    header('Location: index.php');
    exit;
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

// Увеличиваем счетчик скачиваний при запросе на скачивание
if (isset($_GET['download'])) {
    $project->incrementDownloads($projectData['id']);
    $renderer = new TemplateRenderer();
    $html = $renderer->render($templateData, $projectData['data'], $projectData['colors']);

    header('Content-Type: text/html');
    header('Content-Disposition: attachment; filename="' . $projectData['project_slug'] . '.html"');
    echo $html;
    exit;
}

// Генерируем HTML для отображения
$renderer = new TemplateRenderer();
$content = $renderer->render($templateData, $projectData['data'], $projectData['colors']);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($projectData['project_name']); ?> - CVortex</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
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

    body {
        font-family: 'Space Grotesk', sans-serif;
        background: linear-gradient(135deg, #0F172A, #1E293B);
        min-height: 100vh;
        padding: 20px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Шапка */
    .header {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(139, 92, 246, 0.2);
        border-radius: 9999px;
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
        background: linear-gradient(135deg, #8B5CF6, #EC4899);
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
        font-size: 24px;
        font-weight: 700;
        background: linear-gradient(135deg, #8B5CF6, #EC4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .nav-links {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .nav-link {
        color: white;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 9999px;
        transition: background 0.3s;
    }

    .nav-link:hover {
        background: rgba(139, 92, 246, 0.1);
    }

    .btn {
        padding: 10px 24px;
        border-radius: 9999px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #8B5CF6, #EC4899);
        color: white;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        transform: scale(1.05);
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
    }

    .btn-outline {
        background: transparent;
        border: 1px solid rgba(139, 92, 246, 0.5);
    }

    .btn-outline:hover {
        background: rgba(139, 92, 246, 0.1);
    }

    /* Информация о проекте */
    .project-info {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(139, 92, 246, 0.2);
        border-radius: 24px;
        padding: 30px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .project-details h1 {
        font-size: 28px;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #8B5CF6, #EC4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .project-meta {
        display: flex;
        gap: 20px;
        color: #94A3B8;
        font-size: 14px;
        flex-wrap: wrap;
    }

    .project-meta i {
        color: #8B5CF6;
        margin-right: 5px;
    }

    .project-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* Контейнер для контента */
    .content {
        background: white;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.5);
    }

    .content-wrapper {
        padding: 40px;
    }

    /* ===== СТИЛИ ДЛЯ ВСЕХ ТИПОВ ВИЗИТОК И РЕЗЮМЕ ===== */

    /* Общие стили для карточек */
    .business-card,
    .resume-card,
    .resume-minimal,
    .resume-creative,
    .resume-compact,
    .resume-academic,
    .resume-executive {
        width: 100%;
        background: white;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.3);
    }

    .business-card {
        max-width: 500px;
        margin: 0 auto;
    }

    .resume-card,
    .resume-minimal,
    .resume-creative,
    .resume-compact,
    .resume-academic,
    .resume-executive {
        max-width: 900px;
        margin: 0 auto;
    }

    /* ===== ВИЗИТКА 1: Минимализм с акцентом ===== */
    .card-minimalist {
        display: flex;
    }

    .card-accent {
        width: 30px;
    }

    .card-content {
        flex: 1;
        padding: 30px;
    }

    .card-name {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #1e293b;
    }

    .card-title {
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 20px;
        letter-spacing: 0.5px;
    }

    .card-divider {
        width: 50px;
        height: 3px;
        border-radius: 3px;
        margin: 20px 0;
    }

    .card-contact {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        color: #475569;
        font-size: 14px;
    }

    .contact-icon {
        font-size: 18px;
        min-width: 24px;
    }

    .card-company {
        margin-top: 15px;
        font-size: 14px;
        font-weight: 600;
    }

    /* ===== ВИЗИТКА 2: Геометрический стиль ===== */
    .card-geometric {
        position: relative;
        min-height: 300px;
    }

    .geometric-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .shape {
        position: absolute;
        border-radius: 50%;
        filter: blur(40px);
        opacity: 0.3;
    }

    .shape-1 {
        width: 300px;
        height: 300px;
        top: -100px;
        right: -100px;
    }

    .shape-2 {
        width: 200px;
        height: 200px;
        bottom: -50px;
        left: -50px;
    }

    .shape-3 {
        width: 150px;
        height: 150px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .geometric-content {
        position: relative;
        z-index: 1;
        padding: 40px;
        color: white;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .geometric-name {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .geometric-title {
        font-size: 18px;
        opacity: 0.9;
        margin-bottom: 5px;
    }

    .geometric-company {
        font-size: 14px;
        opacity: 0.8;
        margin-bottom: 20px;
    }

    .geometric-divider {
        width: 60px;
        height: 2px;
        background: white;
        margin: 20px 0;
        opacity: 0.5;
    }

    .geometric-contacts {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .geometric-contact {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        opacity: 0.9;
    }

    .geometric-contact i {
        width: 20px;
    }

    /* ===== ВИЗИТКА 3: Сплит-дизайн ===== */
    .card-split {
        display: flex;
    }

    .split-left {
        width: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 0;
    }

    .split-initials {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        color: white;
        backdrop-filter: blur(5px);
    }

    .split-right {
        flex: 1;
        padding: 30px;
    }

    .split-name {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #1e293b;
    }

    .split-title {
        font-size: 16px;
        margin-bottom: 20px;
    }

    .split-details {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .split-detail {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #475569;
        font-size: 14px;
    }

    .split-detail i {
        width: 20px;
    }

    /* ===== ВИЗИТКА 4: Корпоративный стиль ===== */
    .card-corporate {
        padding: 30px;
    }

    .corporate-header {
        border-bottom: 3px solid;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .corporate-name {
        font-size: 26px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .corporate-title {
        font-size: 16px;
    }

    .corporate-company {
        margin-bottom: 20px;
        color: #475569;
        font-size: 14px;
    }

    .corporate-company i {
        margin-right: 8px;
    }

    .corporate-contacts {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .corporate-contact {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #475569;
        font-size: 14px;
    }

    .corporate-contact i {
        width: 20px;
    }

    /* ===== ВИЗИТКА 5: IT-стиль ===== */
    .card-tech {
        border-top: 5px solid;
        padding: 30px;
        font-family: "Fira Code", monospace;
    }

    .tech-name {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .tech-title {
        font-size: 14px;
        margin-bottom: 20px;
    }

    .tech-contacts {
        margin-bottom: 20px;
    }

    .tech-contact {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #475569;
        font-size: 13px;
        padding: 5px 0;
    }

    .tech-icon {
        min-width: 24px;
        font-size: 16px;
    }

    .tech-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }

    .tech-skill {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }

    /* ===== РЕЗЮМЕ 1: Карточный дизайн ===== */
    .resume-header {
        padding: 50px 40px;
        color: white;
    }

    .resume-name {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 10px;
        letter-spacing: -0.5px;
    }

    .resume-position {
        font-size: 20px;
        font-weight: 400;
        opacity: 0.9;
    }

    .resume-body {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 30px;
        padding: 40px;
    }

    .resume-sidebar {
        background: #f8fafc;
        padding: 30px;
        border-radius: 24px;
    }

    .resume-block {
        margin-bottom: 30px;
    }

    .block-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #1e293b;
    }

    .contact-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #475569;
        font-size: 14px;
    }

    .skills-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .skill-chip {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }

    .resume-text {
        color: #475569;
        line-height: 1.8;
    }

    .timeline {
        position: relative;
        padding-left: 20px;
    }

    .timeline::before {
        content: "";
        position: absolute;
        left: 0;
        top: 5px;
        bottom: 5px;
        width: 2px;
        background: #e2e8f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-marker {
        position: absolute;
        left: -24px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid white;
    }

    .timeline-content {
        padding-left: 20px;
        color: #475569;
    }

    /* ===== РЕЗЮМЕ 2: Минималистичный дизайн ===== */
    .resume-minimal {
        padding: 50px;
    }

    .minimal-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .minimal-name {
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #1e293b;
    }

    .minimal-title {
        font-size: 20px;
        margin-bottom: 20px;
    }

    .minimal-line {
        width: 80px;
        height: 3px;
        margin: 0 auto;
        border-radius: 3px;
    }

    .minimal-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .minimal-section {
        margin-bottom: 30px;
    }

    .minimal-section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #1e293b;
        letter-spacing: 0.5px;
    }

    .minimal-contacts {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .minimal-contact {
        color: #475569;
        font-size: 14px;
    }

    .minimal-skills {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .minimal-skill {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #475569;
        font-size: 14px;
    }

    .skill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .minimal-text {
        color: #475569;
        line-height: 1.8;
        font-size: 14px;
    }

    .minimal-exp-item {
        color: #475569;
        font-size: 14px;
        margin-bottom: 15px;
        padding-left: 15px;
        border-left: 2px solid;
    }

    /* ===== РЕЗЮМЕ 3: Креативный дизайн ===== */
    .resume-creative {
        background: white;
    }

    .creative-header {
        position: relative;
        padding: 60px 40px;
        color: white;
        overflow: hidden;
    }

    .creative-shape {
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: rotate(25deg);
    }

    .creative-header-content {
        position: relative;
        z-index: 1;
    }

    .creative-name {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .creative-title {
        font-size: 20px;
        font-weight: 400;
        opacity: 0.9;
    }

    .creative-body {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 30px;
        padding: 40px;
    }

    .creative-sidebar {
        padding: 30px;
        border-radius: 24px;
    }

    .creative-block {
        margin-bottom: 30px;
    }

    .creative-block-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .creative-contact {
        color: #475569;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .creative-skill {
        margin-bottom: 12px;
    }

    .creative-skill-name {
        display: block;
        font-size: 13px;
        margin-bottom: 4px;
        color: #475569;
    }

    .creative-skill-bar {
        height: 6px;
        background: #e2e8f0;
        border-radius: 3px;
        overflow: hidden;
    }

    .creative-skill-progress {
        height: 100%;
        border-radius: 3px;
    }

    .creative-text {
        color: #475569;
        line-height: 1.8;
    }

    .creative-exp-item {
        display: flex;
        gap: 12px;
        margin-bottom: 15px;
    }

    .creative-exp-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-top: 5px;
        flex-shrink: 0;
    }

    .creative-exp-content {
        color: #475569;
        font-size: 14px;
    }

    /* ===== РЕЗЮМЕ 4: Компактный дизайн ===== */
    .resume-compact {
        padding: 40px;
    }

    .compact-header {
        margin-bottom: 40px;
        text-align: center;
    }

    .compact-name {
        font-size: 36px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .compact-title {
        font-size: 18px;
    }

    .compact-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .compact-column-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid;
        color: #1e293b;
    }

    .compact-contact {
        color: #475569;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .compact-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 20px;
    }

    .compact-skill {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
    }

    .compact-education {
        color: #475569;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .compact-text {
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }

    .compact-exp {
        color: #475569;
        font-size: 13px;
        margin-bottom: 8px;
    }

    /* ===== РЕЗЮМЕ 5: Академический дизайн ===== */
    .resume-academic {
        padding: 50px;
    }

    .academic-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .academic-name {
        font-size: 40px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .academic-position {
        color: #475569;
        font-size: 16px;
    }

    .academic-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 40px;
    }

    .academic-section {
        margin-bottom: 30px;
    }

    .academic-section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        padding-left: 10px;
        border-left: 4px solid;
        color: #1e293b;
    }

    .academic-contact {
        color: #475569;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .academic-education {
        color: #475569;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .academic-text {
        color: #475569;
        line-height: 1.8;
    }

    .academic-experience {
        color: #475569;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .academic-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .academic-skill {
        padding: 4px 12px;
        background: #f1f5f9;
        border-radius: 12px;
        font-size: 12px;
        color: #475569;
    }

    /* ===== РЕЗЮМЕ 6: Executive дизайн ===== */
    .resume-executive {
        background: white;
    }

    .executive-top {
        padding: 50px 40px;
        color: white;
    }

    .executive-name {
        font-size: 44px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .executive-title {
        font-size: 18px;
        opacity: 0.9;
    }

    .executive-body {
        padding: 40px;
    }

    .executive-contacts {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .executive-contact {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #475569;
        font-size: 14px;
    }

    .executive-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .executive-block {
        margin-bottom: 30px;
    }

    .executive-block-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #1e293b;
    }

    .executive-text {
        color: #475569;
        line-height: 1.8;
    }

    .executive-achievement {
        display: flex;
        gap: 10px;
        color: #475569;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .executive-achievement i {
        margin-top: 3px;
        flex-shrink: 0;
    }

    .executive-exp {
        color: #475569;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .executive-education {
        color: #475569;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .executive-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .executive-skill {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
    }

    .footer {
        text-align: center;
        margin-top: 30px;
        color: #94A3B8;
        font-size: 14px;
    }

    /* ===== ПОЛНАЯ МОБИЛЬНАЯ АДАПТАЦИЯ ===== */
    @media (max-width: 768px) {
        .container {
            padding: 0 15px;
        }
        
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
        
        .project-info {
            flex-direction: column;
            gap: 15px;
            padding: 20px;
            text-align: center;
        }
        
        .project-details h1 {
            font-size: 24px;
        }
        
        .project-meta {
            justify-content: center;
            gap: 10px;
        }
        
        .project-actions {
            width: 100%;
            justify-content: center;
        }
        
        .content-wrapper {
            padding: 15px;
        }
        
        /* Все типы резюме в одну колонку */
        .resume-body,
        .creative-body,
        .minimal-grid,
        .compact-grid,
        .academic-grid,
        .executive-grid {
            grid-template-columns: 1fr !important;
            gap: 20px;
        }
        
        .resume-header,
        .creative-header,
        .executive-top {
            padding: 30px 20px;
        }
        
        .resume-name,
        .creative-name,
        .executive-name,
        .minimal-name,
        .compact-name,
        .academic-name {
            font-size: 32px !important;
        }
        
        .resume-position,
        .creative-title,
        .executive-title,
        .minimal-title,
        .compact-title,
        .academic-position {
            font-size: 18px !important;
        }
        
        .resume-body,
        .creative-body {
            padding: 15px !important;
        }
        
        .resume-sidebar,
        .creative-sidebar {
            padding: 15px !important;
        }
        
        /* Исправления для текста */
        .resume-text,
        .creative-text,
        .minimal-text,
        .compact-text,
        .academic-text,
        .executive-text,
        .timeline-content,
        .creative-exp-content,
        .compact-exp,
        .academic-experience,
        .executive-exp,
        .executive-achievement {
            word-break: break-word !important;
            overflow-wrap: break-word !important;
            white-space: normal !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            font-size: 14px !important;
            line-height: 1.5 !important;
        }
        
        .timeline-content,
        .creative-exp-content,
        .compact-exp,
        .academic-experience,
        .executive-exp,
        .executive-achievement {
            padding: 10px 12px !important;
        }
        
        .executive-achievement {
            display: flex !important;
            align-items: flex-start !important;
            gap: 8px !important;
        }
        
        .executive-achievement i {
            flex-shrink: 0 !important;
            margin-top: 3px !important;
        }
        
        .executive-skills {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
        
        .executive-skill {
            word-break: break-word !important;
            font-size: 12px !important;
            padding: 4px 10px !important;
        }
        
        .skill-chip,
        .compact-skill,
        .academic-skill,
        .executive-skill {
            font-size: 12px !important;
            padding: 5px 12px !important;
        }
        
        .contact-item {
            font-size: 13px !important;
        }
        
        .block-title {
            font-size: 16px !important;
        }
    }

    @media (max-width: 480px) {
        .project-meta {
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }
        
        .project-actions {
            flex-direction: column;
            width: 100%;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
        
        .resume-name,
        .creative-name,
        .executive-name {
            font-size: 28px !important;
        }
        
        .resume-position,
        .creative-title,
        .executive-title {
            font-size: 16px !important;
        }
        
        .executive-text,
        .executive-exp,
        .executive-education,
        .executive-achievement {
            font-size: 13px !important;
            padding: 8px 10px !important;
        }
        
        .executive-skill {
            font-size: 11px !important;
            padding: 4px 8px !important;
        }
        
        .timeline-content {
            font-size: 12px !important;
            padding: 8px 10px !important;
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
                <a href="index.php" class="nav-link">Главная</a>
                <a href="profile.php" class="nav-link">Профиль</a>
            </div>
        </div>

        <!-- Информация о проекте -->
        <div class="project-info">
            <div class="project-details">
                <h1><?php echo htmlspecialchars($projectData['project_name']); ?></h1>
                <div class="project-meta">
                    <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($projectData['full_name'] ?: $projectData['username']); ?></span>
                    <span><i class="fas fa-palette"></i> <?php echo htmlspecialchars($templateData['name']); ?></span>
                    <span><i class="fas fa-eye"></i> <?php echo $projectData['views']; ?> просмотров</span>
                    <span><i class="fas fa-download"></i> <?php echo $projectData['downloads']; ?> скачиваний</span>
                </div>
            </div>
            <div class="project-actions">
                <a href="?slug=<?php echo $slug; ?>&download=1" class="btn">
                    <i class="fas fa-download"></i> Скачать HTML
                </a>
                <a href="export-pdf.php?slug=<?php echo $slug; ?>" class="btn btn-outline">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
            </div>
        </div>

        <!-- Контент -->
        <div class="content">
            <div class="content-wrapper">
                <?php echo $content; ?>
            </div>
        </div>

        <!-- Подвал -->
        <div class="footer">
            Создано с помощью CVortex
        </div>
    </div>
</body>

</html>
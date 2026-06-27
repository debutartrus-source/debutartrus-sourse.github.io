<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас - CVortex</title>
    <meta name="description" content="CVortex — современный конструктор резюме и визиток. Узнайте о нашем проекте, миссии и целях.">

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
            min-height: 100vh;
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
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 0.5;
            }

            50% {
                opacity: 1;
            }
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
            0% {
                transform: translate(0, 0);
            }

            100% {
                transform: translate(50px, 50px);
            }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }

        /* Шапка */
        .header {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-full);
            padding: 16px 32px;
            margin-bottom: 60px;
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
            padding: 10px 24px;
            border-radius: var(--radius-full);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--gradient-1);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
        }

        /* Контент */
        .page-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 64px;
            font-weight: 800;
            margin-bottom: 20px;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .page-subtitle {
            font-size: 20px;
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Сетка карточек */
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 60px 0;
        }

        .about-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-xl);
            padding: 40px 30px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .about-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(139, 92, 246, 0.3);
        }

        .about-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-1);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .about-card:hover::before {
            opacity: 1;
        }

        .card-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient-1);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: white;
            margin-bottom: 25px;
            transition: all 0.5s;
        }

        .about-card:hover .card-icon {
            transform: rotate(360deg) scale(1.1);
        }

        .about-card h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: white;
        }

        .about-card p {
            color: var(--gray);
            line-height: 1.7;
        }

        /* Секция миссии */
        .mission-section {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-2xl);
            padding: 60px;
            margin: 60px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .mission-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 10s ease-in-out infinite;
        }

        .mission-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: floatReverse 8s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(-30px, 30px);
            }
        }

        @keyframes floatReverse {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(30px, -30px);
            }
        }

        .mission-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .mission-title {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 25px;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .mission-text {
            font-size: 18px;
            color: var(--light);
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .mission-stats {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .mission-stat {
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 700;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            color: var(--gray);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Принципы */
        .principles-section {
            margin: 60px 0;
        }

        .principles-title {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }

        .principles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .principle-item {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-lg);
            padding: 30px;
            text-align: center;
        }

        .principle-item i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .principle-item h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: white;
        }

        .principle-item p {
            color: var(--gray);
            font-size: 14px;
        }

        /* Призыв к действию */
        .cta-section {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(236, 72, 153, 0.1));
            border-radius: var(--radius-2xl);
            padding: 60px;
            margin: 60px 0;
            text-align: center;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }

        .cta-title {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }

        .cta-text {
            color: var(--gray);
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cta {
            padding: 16px 40px;
            font-size: 18px;
        }

        .btn-outline-cta {
            background: transparent;
            border: 2px solid var(--primary);
            color: white;
        }

        .btn-outline-cta:hover {
            background: rgba(139, 92, 246, 0.1);
        }

        /* Футер */
        .footer {
            margin-top: 80px;
            padding-top: 40px;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
            text-align: center;
            color: var(--gray);
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .page-title {
                font-size: 42px;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                border-radius: var(--radius-lg);
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .mission-section {
                padding: 40px 20px;
            }

            .mission-stats {
                gap: 30px;
            }

            .cta-section {
                padding: 40px 20px;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .btn-cta {
                width: 100%;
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
                <a href="index.php" class="nav-link">Главная</a>
                <a href="about.php" class="nav-link">О нас</a>
                <a href="terms.php" class="nav-link">Соглашение</a>
                <a href="privacy.php" class="nav-link">Политика</a>
                <?php if ($user->isAuthenticated()): ?>
                    <a href="profile.php" class="btn">
                        <i class="fas fa-user"></i> Личный кабинет
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn">
                        <i class="fas fa-sign-in-alt"></i> Войти
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Заголовок -->
        <div class="page-header" data-aos="fade-up">
            <h1 class="page-title">О нас</h1>
            <p class="page-subtitle">
                CVortex — это современный конструктор резюме и визиток, созданный для того,
                чтобы каждый мог быстро и просто создать профессиональное представление о себе.
            </p>
        </div>

        <!-- Карточки -->
        <div class="about-grid">
            <div class="about-card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3>Наша миссия</h3>
                <p>
                    Сделать создание резюме и визиток простым, быстрым и доступным для каждого.
                    Мы верим, что хорошее первое впечатление не должно требовать диплома дизайнера.
                </p>
            </div>

            <div class="about-card" data-aos="fade-up" data-aos-delay="200">
                <div class="card-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Наша цель</h3>
                <p>
                    Предоставить современные, стильные и профессиональные шаблоны, которые
                    помогут выделиться среди других кандидатов и произвести правильное впечатление.
                </p>
            </div>

            <div class="about-card" data-aos="fade-up" data-aos-delay="300">
                <div class="card-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Наши ценности</h3>
                <p>
                    Честность, прозрачность и доступность. Никаких скрытых платежей, никакой
                    рекламы — только полезный инструмент, который работает.
                </p>
            </div>
        </div>

        <!-- Секция миссии -->
        <div class="mission-section" data-aos="zoom-in">
            <div class="mission-content">
                <h2 class="mission-title">Почему мы это делаем</h2>
                <p class="mission-text">
                    В современном мире первое впечатление часто складывается из одного взгляда на резюме или визитку.
                    Мы хотим, чтобы у каждого была возможность создать профессиональный образ, не тратя при этом
                    недели на изучение дизайна или огромные бюджеты на дизайнеров.
                </p>
                <p class="mission-text">
                    CVortex — это инструмент, который объединяет простоту использования и профессиональный дизайн.
                    Мы постоянно работаем над улучшением сервиса, добавляем новые шаблоны и функции, чтобы
                    вы могли быть уверены в своем представлении.
                </p>
                <div class="mission-stats">
                    <div class="mission-stat">
                        <div class="stat-number">20+</div>
                        <div class="stat-label">Шаблонов</div>
                    </div>
                    <div class="mission-stat">
                        <div class="stat-number"><?php
                                                    $usersCount = $db->fetchOne("SELECT COUNT(*) as count FROM users")['count'] ?? 0;
                                                    echo $usersCount;
                                                    ?></div>
                        <div class="stat-label">Пользователей</div>
                    </div>
                    <div class="mission-stat">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Бесплатно</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Принципы -->
        <div class="principles-section" data-aos="fade-up">
            <h2 class="principles-title">Наши принципы</h2>
            <div class="principles-grid">
                <div class="principle-item">
                    <i class="fas fa-check-circle"></i>
                    <h4>Честность</h4>
                    <p>Никаких скрытых подписок и неожиданных платежей. Всегда только то, что мы обещаем.</p>
                </div>
                <div class="principle-item">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Конфиденциальность</h4>
                    <p>Ваши данные принадлежат только вам. Мы не передаем их третьим лицам.</p>
                </div>
                <div class="principle-item">
                    <i class="fas fa-universal-access"></i>
                    <h4>Доступность</h4>
                    <p>Наш сервис бесплатен для всех. Мы считаем, что качественное резюме не должно стоить денег.</p>
                </div>
                <div class="principle-item">
                    <i class="fas fa-sync-alt"></i>
                    <h4>Постоянное развитие</h4>
                    <p>Мы регулярно обновляем шаблоны и добавляем новые функции, чтобы идти в ногу со временем.</p>
                </div>
            </div>
        </div>

        <!-- Призыв к действию -->
        <div class="cta-section" data-aos="fade-up">
            <h2 class="cta-title">Готовы создать свое резюме?</h2>
            <p class="cta-text">
                Присоединяйтесь к тысячам пользователей, которые уже создали профессиональные резюме и визитки с CVortex.
            </p>
            <div class="cta-buttons">
                <?php if ($user->isAuthenticated()): ?>
                    <a href="constructor.php" class="btn btn-cta">
                        <i class="fas fa-plus-circle"></i>
                        Создать проект
                    </a>
                    <a href="profile.php" class="btn btn-outline-cta btn-cta">
                        <i class="fas fa-folder"></i>
                        Мои проекты
                    </a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-cta">
                        <i class="fas fa-user-plus"></i>
                        Начать бесплатно
                    </a>
                    <a href="login.php" class="btn btn-outline-cta btn-cta">
                        <i class="fas fa-sign-in-alt"></i>
                        Войти
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Футер -->
        <div class="footer">
            <div class="footer-links">
                <a href="index.php">Главная</a>
                <a href="about.php">О нас</a>
                <a href="terms.php">Пользовательское соглашение</a>
                <a href="privacy.php">Политика конфиденциальности</a>
            </div>
            <p>© <?php echo date('Y'); ?> CVortex. Все права защищены.</p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>

</html>
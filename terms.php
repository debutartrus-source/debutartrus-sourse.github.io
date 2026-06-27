<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользовательское соглашение - CVortex</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="/assets/images/favicon/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon/favicon.svg" />
<link rel="shortcut icon" href="/assets/images/favicon/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon/apple-touch-icon.png" />
<link rel="manifest" href="/assets/images/favicon/site.webmanifest" />
    <style>
        /* Те же стили, что и в about.php */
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

            --radius-full: 9999px;
            --radius-xl: 24px;
            --radius-lg: 16px;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--darker);
            color: var(--light);
            min-height: 100vh;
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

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

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .last-updated {
            color: var(--gray);
            font-size: 14px;
        }

        .content {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: var(--radius-xl);
            padding: 50px;
        }

        .section {
            margin-bottom: 40px;
        }

        .section h2 {
            font-size: 24px;
            color: white;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section h2 i {
            color: var(--primary);
        }

        .section h3 {
            font-size: 18px;
            color: var(--primary-light);
            margin: 20px 0 10px;
        }

        .section p {
            color: var(--gray);
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .section ul {
            list-style: none;
            margin: 15px 0;
        }

        .section li {
            color: var(--gray);
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
        }

        .section li:before {
            content: "•";
            color: var(--primary);
            position: absolute;
            left: 0;
            font-size: 20px;
        }

        .highlight {
            color: var(--primary);
            font-weight: 500;
        }

        .footer {
            margin-top: 60px;
            padding-top: 40px;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
            text-align: center;
            color: var(--gray);
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
            }

            .content {
                padding: 30px 20px;
            }

            .page-title {
                font-size: 36px;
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

        <!-- Контент -->
        <div class="page-header">
            <h1 class="page-title">Пользовательское соглашение</h1>
            <div class="last-updated">Последнее обновление: 15 февраля 2026 г.</div>
        </div>

        <div class="content">
            <div class="section">
                <h2><i class="fas fa-info-circle"></i> 1. Общие положения</h2>
                <p>
                    1.1. Используя сайт CVortex (далее — «Сервис»), вы соглашаетесь с условиями настоящего соглашения.
                </p>
                <p>
                    1.2. Сервис предоставляется <span class="highlight">бесплатно</span> и не требует никаких платежей.
                </p>
                <p>
                    1.3. Администрация Сервиса оставляет за собой право изменять условия соглашения без предварительного уведомления. Актуальная версия всегда доступна по адресу cvortex.ru/terms.php.
                </p>
            </div>

            <div class="section">
                <h2><i class="fas fa-user-plus"></i> 2. Регистрация и учетная запись</h2>
                <p>
                    2.1. Для создания проектов необходима регистрация. Вы обязуетесь предоставлять достоверную информацию.
                </p>
                <p>
                    2.2. Вы несете ответственность за сохранность своих данных для входа. Администрация не хранит пароли в открытом виде.
                </p>
                <p>
                    2.3. Вы можете удалить свою учетную запись в любой момент, обратившись в поддержку. Все ваши проекты будут удалены.
                </p>
            </div>

            <div class="section">
                <h2><i class="fas fa-file-alt"></i> 3. Создание проектов</h2>
                <p>
                    3.1. Вы можете создавать неограниченное количество проектов (резюме и визиток).
                </p>
                <p>
                    3.2. Все поля в формах <span class="highlight">необязательны</span> для заполнения — вы сами решаете, какую информацию указывать.
                </p>
                <p>
                    3.3. Вы можете сделать проект публичным (доступным по ссылке) или приватным (только для вас).
                </p>
                <p>
                    3.4. Вы несете ответственность за содержание созданных проектов. Запрещено размещать:
                </p>
                <ul>
                    <li>Незаконную информацию</li>
                    <li>Оскорбительные материалы</li>
                    <li>Чужие персональные данные без согласия</li>
                </ul>
            </div>

            <div class="section">
                <h2><i class="fas fa-copyright"></i> 4. Права на проекты</h2>
                <p>
                    4.1. Все созданные вами проекты являются вашей интеллектуальной собственностью.
                </p>
                <p>
                    4.2. CVortex не претендует на права на содержание ваших резюме и визиток.
                </p>
                <p>
                    4.3. Шаблоны, предоставляемые Сервисом, могут использоваться для создания любых проектов.
                </p>
            </div>

            <div class="section">
                <h2><i class="fas fa-shield-alt"></i> 5. Ответственность</h2>
                <p>
                    5.1. Сервис предоставляется «как есть». Администрация не гарантирует бесперебойную работу и не несет ответственности за возможные убытки.
                </p>
                <p>
                    5.2. Администрация не проверяет содержание проектов и не несет ответственности за действия пользователей.
                </p>
                <p>
                    5.3. В случае нарушения условий соглашения, администрация имеет право заблокировать учетную запись без предупреждения.
                </p>
            </div>

            <div class="section">
                <h2><i class="fas fa-envelope"></i> 6. Обратная связь</h2>
                <p>
                    По всем вопросам вы можете обращаться по электронной почте: <span class="highlight">sapporttm@gmail.com</span>
                </p>
                <p>
                    Мы стараемся отвечать в течение 24 часов в рабочие дни.
                </p>
            </div>
        </div>

        <div class="footer">
            <p>© <?php echo date('Y'); ?> CVortex. Все права защищены.</p>
        </div>
    </div>
</body>

</html>
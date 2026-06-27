<?php
require_once 'includes/config.php';

// Если уже авторизован, перенаправляем в профиль
if ($user->isAuthenticated()) {
    header('Location: profile.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Собираем данные для регистрации
    $userData = [
        'username' => $_POST['username'] ?? '',
        'email' => $_POST['email'] ?? '',
        'password' => $_POST['password'] ?? '',
        'password_confirm' => $_POST['password_confirm'] ?? '',
        'full_name' => $_POST['full_name'] ?? '',
        'terms' => $_POST['terms'] ?? ''
    ];

    // Вызываем метод регистрации
    $result = $user->register($userData);

    if ($result['success']) {
        // Если регистрация успешна, автоматически входим
        $_SESSION['user_id'] = $result['user_id'];
        header('Location: profile.php');
        exit;
    } else {
        $errors = $result['errors'];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - CV Builder</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h1 {
            font-size: 32px;
            color: #1e1e2f;
            margin-bottom: 10px;
        }

        .register-header p {
            color: #6c757d;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
            font-size: 14px;
        }

        .form-label i {
            color: #667eea;
            margin-right: 8px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-control.is-invalid {
            border-color: #f72585;
        }

        .error-message {
            color: #f72585;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }

        .register-footer {
            text-align: center;
            margin-top: 30px;
            color: #6c757d;
        }

        .register-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            background: #fff5f5;
            border-left: 4px solid #f72585;
            color: #f72585;
        }

        .alert-success {
            background: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }

        .terms-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }

        .terms-checkbox input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .terms-checkbox label {
            color: #495057;
            font-size: 14px;
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: all 0.3s;
        }

        .password-strength-text {
            font-size: 12px;
            margin-top: 5px;
            text-align: right;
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
    <div class="register-container">
        <div class="register-header">
            <div style="font-size: 48px; margin-bottom: 20px;">📝</div>
            <h1>Создать аккаунт</h1>
            <p>Присоединяйтесь к CV Builder бесплатно</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Ошибки регистрации:</strong>
                    <ul style="margin-top: 5px; margin-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="registerForm">
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-user"></i>
                    Имя пользователя *
                </label>
                <input type="text"
                    name="username"
                    class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>"
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                    required>
                <?php if (isset($errors['username'])): ?>
                    <div class="error-message"><?php echo $errors['username']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-envelope"></i>
                    Email *
                </label>
                <input type="email"
                    name="email"
                    class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required>
                <?php if (isset($errors['email'])): ?>
                    <div class="error-message"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-user-tag"></i>
                    Полное имя (необязательно)
                </label>
                <input type="text"
                    name="full_name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-lock"></i>
                    Пароль *
                </label>
                <input type="password"
                    name="password"
                    id="password"
                    class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                    required>
                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
                <div class="password-strength-text" id="strengthText"></div>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-lock"></i>
                    Подтверждение пароля *
                </label>
                <input type="password"
                    name="password_confirm"
                    id="passwordConfirm"
                    class="form-control <?php echo isset($errors['password_confirm']) ? 'is-invalid' : ''; ?>"
                    required>
                <?php if (isset($errors['password_confirm'])): ?>
                    <div class="error-message"><?php echo $errors['password_confirm']; ?></div>
                <?php endif; ?>
            </div>

            <div class="terms-checkbox">
                <input type="checkbox" name="terms" id="terms" required>
                <label for="terms">
                    Я принимаю <a href="#">условия использования</a>
                </label>
            </div>

            <button type="submit" class="btn">
                <i class="fas fa-user-plus"></i>
                Зарегистрироваться
            </button>
        </form>

        <div class="register-footer">
            <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
        </div>
    </div>

    <script>
        // Проверка надежности пароля
        const password = document.getElementById('password');
        const passwordConfirm = document.getElementById('passwordConfirm');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        password.addEventListener('input', function() {
            const val = this.value;
            let strength = 0;

            if (val.length >= 6) strength += 25;
            if (val.match(/[a-z]+/)) strength += 25;
            if (val.match(/[A-Z]+/)) strength += 25;
            if (val.match(/[0-9]+/)) strength += 25;

            strengthBar.style.width = strength + '%';

            if (strength <= 25) {
                strengthBar.style.background = '#f72585';
                strengthText.textContent = 'Слабый';
                strengthText.style.color = '#f72585';
            } else if (strength <= 50) {
                strengthBar.style.background = '#f8961e';
                strengthText.textContent = 'Средний';
                strengthText.style.color = '#f8961e';
            } else if (strength <= 75) {
                strengthBar.style.background = '#f9c74f';
                strengthText.textContent = 'Хороший';
                strengthText.style.color = '#f9c74f';
            } else {
                strengthBar.style.background = '#4cc9f0';
                strengthText.textContent = 'Надежный';
                strengthText.style.color = '#4cc9f0';
            }
        });

        // Валидация формы перед отправкой
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('passwordConfirm').value;

            if (password !== confirm) {
                e.preventDefault();
                alert('Пароли не совпадают!');
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('Пароль должен быть минимум 6 символов!');
            }
        });
    </script>
</body>

</html>
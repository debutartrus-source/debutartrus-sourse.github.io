<?php
// Включаем отображение всех ошибок для отладки
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Запускаем сессию
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/config.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h2>🔐 Проверка доступа к sitemap_gen.php</h2>";

// Отладка сессии
echo "<h3>Данные сессии:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Проверяем, авторизован ли администратор
if (!isset($_SESSION['admin_id'])) {
    echo "<p style='color: red; font-weight: bold;'>❌ Доступ запрещён: не авторизован</p>";
    echo "<p>Возможные причины:</p>";
    echo "<ul>";
    echo "<li>Вы не вошли в админку</li>";
    echo "<li>Сессия истекла</li>";
    echo "<li>Проблема с путями к сессии</li>";
    echo "</ul>";
    echo "<p><a href='/admin/login.php'>Перейти к входу в админку</a></p>";
    exit;
}

echo "<p style='color: green; font-weight: bold;'>✅ Доступ разрешён!</p>";
echo "<p>Admin ID: " . $_SESSION['admin_id'] . "</p>";
echo "<p>Admin Name: " . ($_SESSION['admin_name'] ?? 'Не указан') . "</p>";

// Функция для добавления URL в sitemap
function addUrl(&$xml, $loc, $priority = 0.5, $changefreq = 'monthly') {
    $date = date('Y-m-d');
    $xml .= "\n  <url>";
    $xml .= "\n    <loc>" . htmlspecialchars($loc) . "</loc>";
    $xml .= "\n    <lastmod>" . $date . "</lastmod>";
    $xml .= "\n    <changefreq>$changefreq</changefreq>";
    $xml .= "\n    <priority>$priority</priority>";
    $xml .= "\n  </url>";
}

// Проверка подключения к БД
try {
    $test = $db->query("SELECT 1")->fetch();
    echo "<p style='color: green;'>✅ Подключение к БД работает</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Ошибка подключения к БД: " . $e->getMessage() . "</p>";
    exit;
}

// Генерация sitemap
try {
    // Начинаем XML
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">";

    // 1. Главная страница
    addUrl($xml, 'https://cvortex.ru/', 1.0, 'daily');
    echo "<p>✅ Добавлена главная страница</p>";

    // 2. Статические страницы
    $staticPages = [
        'about.php' => ['priority' => 0.7, 'freq' => 'monthly'],
        'terms.php' => ['priority' => 0.3, 'freq' => 'yearly'],
        'privacy.php' => ['priority' => 0.3, 'freq' => 'yearly'],
        'blog/index.php' => ['priority' => 0.8, 'freq' => 'daily'],
    ];

    foreach ($staticPages as $page => $data) {
        addUrl($xml, 'https://cvortex.ru/' . $page, $data['priority'], $data['freq']);
    }
    echo "<p>✅ Добавлены статические страницы</p>";

    // 3. Шаблоны
    try {
        $templates = $db->fetchAll("SELECT template_id FROM templates WHERE is_active = 1");
        echo "<p>✅ Найдено шаблонов: " . count($templates) . "</p>";
        
        foreach ($templates as $t) {
            addUrl($xml, 'https://cvortex.ru/constructor.php?template=' . $t['template_id'], 0.6, 'monthly');
        }
    } catch (Exception $e) {
        echo "<p style='color: orange;'>⚠️ Ошибка при получении шаблонов: " . $e->getMessage() . "</p>";
    }

    // 4. Публичные проекты
    try {
        $projects = $db->fetchAll("SELECT project_slug FROM projects WHERE is_public = 1 ORDER BY updated_at DESC LIMIT 500");
        echo "<p>✅ Найдено публичных проектов: " . count($projects) . "</p>";
        
        foreach ($projects as $p) {
            addUrl($xml, 'https://cvortex.ru/view.php?slug=' . $p['project_slug'], 0.8, 'weekly');
        }
    } catch (Exception $e) {
        echo "<p style='color: orange;'>⚠️ Ошибка при получении проектов: " . $e->getMessage() . "</p>";
    }

    // 5. Статьи блога
    try {
        // Проверяем, существует ли таблица blog_posts
        $tables = $db->fetchAll("SHOW TABLES");
        $tableExists = false;
        foreach ($tables as $table) {
            if (in_array('blog_posts', $table)) {
                $tableExists = true;
                break;
            }
        }
        
        if ($tableExists) {
            $blogPosts = $db->fetchAll("SELECT slug FROM blog_posts WHERE status = 'published' ORDER BY updated_at DESC");
            echo "<p>✅ Найдено статей: " . count($blogPosts) . "</p>";
            
            foreach ($blogPosts as $post) {
                addUrl($xml, 'https://cvortex.ru/blog/post.php?slug=' . $post['slug'], 0.9, 'weekly');
            }
        } else {
            echo "<p style='color: orange;'>⚠️ Таблица blog_posts не существует</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: orange;'>⚠️ Ошибка при получении статей: " . $e->getMessage() . "</p>";
    }

    $xml .= "\n</urlset>";

    // Сохраняем в файл
    $filepath = __DIR__ . '/sitemap.xml';
    
    if (file_put_contents($filepath, $xml)) {
        echo "<p style='color: green; font-weight: bold;'>✅ Sitemap.xml успешно создан!</p>";
        echo "<p>📁 Файл: " . $filepath . "</p>";
        echo "<p>📊 Размер: " . round(filesize($filepath) / 1024, 2) . " KB</p>";
        echo "<p>🔗 URL-адресов: " . substr_count($xml, '<url>') . "</p>";
        echo "<p><a href='sitemap.xml' target='_blank' style='background: #8B5CF6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Просмотреть sitemap.xml</a></p>";
    } else {
        echo "<p style='color: red;'>❌ Ошибка при сохранении файла</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red; font-weight: bold;'>❌ Критическая ошибка: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Ссылка для возврата в админку
echo "<p style='margin-top: 30px;'><a href='/admin/index.php' style='color: #8B5CF6;'>← Вернуться в админку</a></p>";
?>
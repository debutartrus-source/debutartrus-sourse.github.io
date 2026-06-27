<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

header('Content-Type: application/json');

// Функция для логирования
function debug_log($msg) {
    $logFile = __DIR__ . '/debug_project.log';
    file_put_contents($logFile, date('Y-m-d H:i:s') . ' - ' . $msg . "\n", FILE_APPEND);
}

debug_log('=== НАЧАЛО СОХРАНЕНИЯ ===');

try {
    // Проверка авторизации
    if (!$user->isAuthenticated()) {
        debug_log('Ошибка: пользователь не авторизован');
        echo json_encode(['success' => false, 'error' => 'Не авторизован']);
        exit;
    }

    $userId = $user->getCurrentUserId();
    debug_log('ID пользователя: ' . ($userId ?? 'null'));

    if (!$userId) {
        debug_log('Ошибка: ID пользователя не найден');
        echo json_encode(['success' => false, 'error' => 'ID пользователя не найден']);
        exit;
    }

    // Получаем данные
    $input = json_decode(file_get_contents('php://input'), true);
    debug_log('Входные данные: ' . print_r($input, true));

    if (!$input) {
        debug_log('Ошибка: нет данных');
        echo json_encode(['success' => false, 'error' => 'Нет данных']);
        exit;
    }

    // Проверяем обязательные поля
    if (!isset($input['action']) || !isset($input['project_name']) || !isset($input['template_id'])) {
        debug_log('Ошибка: отсутствуют обязательные поля');
        echo json_encode(['success' => false, 'error' => 'Отсутствуют обязательные поля']);
        exit;
    }

    $project = new Project();
    
    // Получаем ID шаблона из базы
    $db = Database::getInstance();
    $template = $db->fetchOne(
        "SELECT id FROM templates WHERE template_id = ?",
        [$input['template_id']]
    );
    
    debug_log('Шаблон найден: ' . print_r($template, true));
    
    if (!$template) {
        echo json_encode(['success' => false, 'error' => 'Шаблон не найден']);
        exit;
    }
    
    if ($input['action'] === 'create') {
        debug_log('Создание нового проекта');
        
        $result = $project->create($userId, [
            'project_name' => $input['project_name'],
            'template_id' => $template['id'],
            'data' => $input['data'] ?? [],
            'is_public' => $input['is_public'] ?? 1
        ]);
        
        debug_log('Результат создания: ' . print_r($result, true));
        
        echo json_encode([
            'success' => true,
            'message' => 'Проект создан',
            'project' => $result
        ]);
        
    } elseif ($input['action'] === 'update') {
        debug_log('Обновление проекта');
        
        $result = $project->update($input['id'], $userId, [
            'project_name' => $input['project_name'],
            'data' => $input['data'] ?? [],
            'is_public' => $input['is_public'] ?? 1
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Проект обновлен'
        ]);
        
    } else {
        echo json_encode(['success' => false, 'error' => 'Неизвестное действие']);
    }
    
} catch (Exception $e) {
    debug_log('ИСКЛЮЧЕНИЕ: ' . $e->getMessage());
    debug_log('Файл: ' . $e->getFile() . ':' . $e->getLine());
    echo json_encode(['success' => false, 'error' => 'Ошибка: ' . $e->getMessage()]);
}

debug_log('=== КОНЕЦ ===');
exit;
// Обновляем sitemap после изменений
@file_get_contents('https://cvortex.ru/sitemap_gen.php');
?>
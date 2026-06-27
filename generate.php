<?php


/**
 * Обработчик генерации страницы
 * Упрощенная версия
 */
require_once 'includes/config.php';

// Только POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Получаем данные
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['template']) || !isset($input['data'])) {
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid data']);
    exit;
}

try {
    // Создаем объекты
    $renderer = new TemplateRenderer();
    $storage = new DataStorage();

    // Генерируем HTML
    $html = $renderer->render($input['template'], $input['data']);

    // Сохраняем файл
    $filename = $renderer->saveToFile($html, $input['template']);

    if (!$filename) {
        throw new Exception('Не удалось сохранить файл');
    }

    // Сохраняем в сессию
    $pageId = $storage->generateUniqueId();
    $storage->saveToSession($pageId, [
        'filename' => $filename,
        'template' => $input['template'],
        'data' => $input['data']
    ]);

    // Успешный ответ
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'filename' => $filename,
        'url' => 'view.php?page=' . $pageId
    ]);
} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

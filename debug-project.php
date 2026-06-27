<?php
require_once 'includes/config.php';

$slug = $_GET['slug'] ?? '';

if (!$slug) {
    die('Укажите slug проекта');
}

$project = new Project();
$projectData = $project->getBySlug($slug);

echo "<h2>Данные проекта: {$projectData['project_name']}</h2>";

echo "<h3>Данные из БД:</h3>";
echo "<pre>";
print_r($projectData);
echo "</pre>";

echo "<h3>Данные (поле data):</h3>";
echo "<pre>";
print_r($projectData['data']);
echo "</pre>";

if (empty($projectData['data'])) {
    echo "<p style='color: red;'>❌ Данные проекта пусты!</p>";
} else {
    echo "<p style='color: green;'>✅ Данные есть</p>";
}
